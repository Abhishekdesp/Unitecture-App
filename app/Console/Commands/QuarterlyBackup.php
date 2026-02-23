<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class QuarterlyBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:quarterly {--user= : User ID to send the backup to (bypasses SuperAdmin check)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Creates a zip backup of attendance and leave database tables.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("--- Starting Quarterly Backup ---");

        $targetUserId = $this->option('user');

        // Define file names
        $date = \Carbon\Carbon::now()->format('Y-m-d');
        $sqlFile = storage_path("app/attendance_backup_{$date}.sql");
        $zipFile = storage_path("app/attendance_backup_{$date}.zip");

        $tables = ['attendances', 'attendance_logs', 'leaves', 'manual_attendance_requests'];

        $this->info("Exporting database tables to {$sqlFile}...");

        try {
            // Open file for writing
            $fileHandler = fopen($sqlFile, 'w');

            // Add header
            fwrite($fileHandler, "-- Unitecture Database Backup\n");
            fwrite($fileHandler, "-- Generated: " . \Carbon\Carbon::now()->toDateTimeString() . "\n\n");
            fwrite($fileHandler, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            foreach ($tables as $table) {
                $this->info("Exporting table: {$table}");

                // 1. Get Create Table statement
                $createStmt = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `{$table}`");
                if (!empty($createStmt)) {
                    $createProperty = 'Create Table';
                    fwrite($fileHandler, "\n-- Table structure for `{$table}`\n");
                    fwrite($fileHandler, "DROP TABLE IF EXISTS `{$table}`;\n");
                    fwrite($fileHandler, $createStmt[0]->$createProperty . ";\n\n");
                }

                // 2. Get Data
                fwrite($fileHandler, "-- Data for `{$table}`\n");
                $rows = \Illuminate\Support\Facades\DB::table($table)->get();

                if ($rows->count() > 0) {
                    foreach ($rows as $row) {
                        $values = [];
                        foreach ((array) $row as $column => $value) {
                            if (is_null($value)) {
                                $values[] = 'NULL';
                            } else {
                                // Escape single quotes and backslashes
                                $escapedValue = str_replace(['\\', "'"], ['\\\\', "''"], $value);
                                $values[] = "'" . $escapedValue . "'";
                            }
                        }

                        $valuesString = implode(', ', $values);
                        fwrite($fileHandler, "INSERT INTO `{$table}` VALUES ({$valuesString});\n");
                    }
                    fwrite($fileHandler, "\n");
                }
            }

            fwrite($fileHandler, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($fileHandler);

            $this->info("SQL dump completed successfully via PHP DB abstraction.");

        } catch (\Exception $e) {
            $this->error("Failed to generate SQL dump: " . $e->getMessage());
            Log::error("Quarterly Backup Failed: " . $e->getMessage());
            return Command::FAILURE;
        }

        // Zip the file
        $this->info("Compressing into ZIP archive...");

        // This command assumes zip is installed on the system (which is usually true for Mac/Linux environments)
        // For Windows, powershell Compress-Archive could be used as an alternative if zip isn't available
        $zipCommand = "zip -j {$zipFile} {$sqlFile}";

        // If the OS is Windows, we might need to adjust the zip command
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $zipCommand = "powershell Compress-Archive -Path {$sqlFile} -DestinationPath {$zipFile} -Force";
        }

        exec($zipCommand, $output, $resultCode);

        if ($resultCode !== 0) {
            $this->error("Failed to compress file. Ensure 'zip' or powershell is available.");
            Log::error("Quarterly Backup Failed: Compression returned code {$resultCode}");
            // Clean up the left over SQL
            @unlink($sqlFile);
            return Command::FAILURE;
        }

        $this->info("Backup compressed successfully.");

        // Delete the original .sql file to save space
        if (file_exists($sqlFile)) {
            unlink($sqlFile);
            $this->info("Deleted temporary SQL file.");
        }

        $this->info("Quarterly Backup Complete! File saved at: {$zipFile}");
        Log::info("Quarterly Backup Complete: Generated {$zipFile}");

        // --- Send via Telegram ---
        $this->sendBackupViaTelegram($zipFile, $date, $targetUserId);

        return Command::SUCCESS;
    }

    private function sendBackupViaTelegram($filePath, $date, $targetUserId = null)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        if (!$token) {
            $this->warn("TELEGRAM_BOT_TOKEN not configured. Skipping Telegram delivery.");
            return;
        }

        if ($targetUserId) {
            $recipients = \App\Models\User::where('id', $targetUserId)->whereNotNull('telegram_chat_id')->get();
            if ($recipients->isEmpty()) {
                $this->error("Target user not found or has no Telegram Chat ID configured.");
                return;
            }
            $this->info("Sending manual backup request directly to " . $recipients->first()->full_name);
        } else {
            // Default Behavior: Find Admins (role_id = 2) and SuperAdmins (role_id = 3) with a configured chat ID
            $recipients = \App\Models\User::whereIn('role_id', [2, 3])->whereNotNull('telegram_chat_id')->get();
            if ($recipients->isEmpty()) {
                $this->info("No Admins or SuperAdmins with Telegram Chat IDs found.");
                return;
            }
        }

        foreach ($recipients as $recipient) {
            try {
                $response = \Illuminate\Support\Facades\Http::attach(
                    'document',
                    file_get_contents($filePath),
                    basename($filePath)
                )->post("https://api.telegram.org/bot{$token}/sendDocument", [
                            'chat_id' => $recipient->telegram_chat_id,
                            'caption' => "📦 *Database Backup*\nDate: {$date}\nContains: Attendance, Logs, Leaves, and Manual Requests.",
                            'parse_mode' => 'Markdown'
                        ]);

                if ($response->successful()) {
                    $this->info("Backup sent to {$recipient->full_name} via Telegram.");
                } else {
                    $this->error("Failed to send backup to {$recipient->full_name}. Response: " . $response->body());
                }
            } catch (\Exception $e) {
                $this->error("Error sending backup to Telegram API: " . $e->getMessage());
            }
        }
    }
}

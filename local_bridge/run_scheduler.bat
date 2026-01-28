@echo off
cd /d "C:\Users\Increpe\Unitecture-App"
echo [%date% %time%] Starting Laravel Scheduler... >> local_bridge\scheduler_log.txt
:loop
php artisan schedule:run >> local_bridge\scheduler_log.txt 2>&1
echo [%date% %time%] Scheduler ran. Waiting 1 minute... >> local_bridge\scheduler_log.txt
timeout /t 60
goto loop

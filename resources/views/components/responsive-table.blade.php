{{-- Responsive Table Component --}}
@props(['headers' => [], 'mobileCardView' => false])

@if($mobileCardView)
    {{-- Mobile: Card View --}}
    <div class="block md:hidden space-y-3">
        {{ $mobileCards ?? '' }}
    </div>
    
    {{-- Desktop: Table View --}}
    <div class="hidden md:block overflow-x-auto rounded-lg border border-slate-200">
        <table class="min-w-full divide-y divide-slate-200 bg-white">
            <thead class="bg-slate-50">
                <tr>
                    @foreach($headers as $header)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>
@else
    {{-- Always Table View (with horizontal scroll on mobile) --}}
    <div class="overflow-x-auto rounded-lg border border-slate-200 -mx-4 sm:mx-0">
        <table class="min-w-full divide-y divide-slate-200 bg-white">
            <thead class="bg-slate-50">
                <tr>
                    @foreach($headers as $header)
                        <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider whitespace-nowrap">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>
@endif

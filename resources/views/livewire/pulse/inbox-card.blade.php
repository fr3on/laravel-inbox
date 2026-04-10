<x-pulse::card :cols="$cols" :rows="$rows" class="overflow-hidden">
    <x-pulse::card-header
        name="Latest Notifications"
        title="Recent intercepted notifications across all channels."
        details="captured in development"
    >
        <x-slot:icon>
            <x-pulse::icons.chat-bubble-left-right />
        </x-slot:icon>
    </x-pulse::card-header>

    <x-pulse::scroll :expanding="$expanding">
        @if ($total === 0)
            <x-pulse::no-results />
        @else
            <div class="px-4 py-3">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-2xl font-bold">{{ $total }}</span>
                    <span class="text-xs text-gray-500 uppercase tracking-widest font-bold">Total Intercepted</span>
                </div>

                <div class="space-y-2">
                    @foreach ($byChannel as $channel => $count)
                        <div class="flex items-center gap-2">
                            <div class="flex-1 text-sm font-medium">{{ ucfirst($channel) }}</div>
                            <div class="text-sm font-bold">{{ $count }}</div>
                            <div class="w-24 h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500" style="width: {{ ($count / $total) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </x-pulse::scroll>
</x-pulse::card>

<?php

namespace Fr3on\Inbox\Pulse;

use Fr3on\Inbox\Storage\InboxStore;
use Laravel\Pulse\Livewire\Card;
use Livewire\Attributes\Lazy;

#[Lazy]
class InboxPulseCard extends Card
{
    public function render()
    {
        $store = app(InboxStore::class);
        $notifications = $store->all(100);
        $total = count($notifications);
        
        $byChannel = [];
        foreach ($notifications as $n) {
            $channel = $n['channel'];
            $byChannel[$channel] = ($byChannel[$channel] ?? 0) + 1;
        }

        return view('inbox::livewire.pulse.inbox-card', [
            'total' => $total,
            'byChannel' => $byChannel,
        ]);
    }
}

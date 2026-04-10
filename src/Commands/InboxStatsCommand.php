<?php

namespace Fr3on\Inbox\Commands;

use Fr3on\Inbox\Storage\InboxStore;
use Illuminate\Console\Command;

class InboxStatsCommand extends Command
{
    protected $signature = 'inbox:info';

    protected $description = 'View summary of captured notifications in Inbox';

    public function handle(InboxStore $store)
    {
        $notifications = $store->all(1000);
        $total = count($notifications);

        if ($total === 0) {
            $this->info('Inbox is empty.');
            return;
        }

        $this->info("Captured Notifications: {$total}");
        
        $byChannel = [];
        foreach ($notifications as $n) {
            $channel = $n['channel'];
            $byChannel[$channel] = ($byChannel[$channel] ?? 0) + 1;
        }

        $table = [];
        foreach ($byChannel as $channel => $count) {
            $table[] = [$channel, $count];
        }

        $this->table(['Channel', 'Count'], $table);
    }
}

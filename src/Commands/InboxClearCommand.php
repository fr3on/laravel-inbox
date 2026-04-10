<?php

namespace Fr3on\Inbox\Commands;

use Fr3on\Inbox\Storage\InboxStore;
use Illuminate\Console\Command;

class InboxClearCommand extends Command
{
    protected $signature = 'inbox:clear';

    protected $description = 'Clear all intercepted notifications from the Inbox store';

    public function handle(InboxStore $store)
    {
        if ($this->confirm('Are you sure you want to clear all notifications?')) {
            $store->clear();
            $this->info('Inbox cleared successfully.');
        }
    }
}

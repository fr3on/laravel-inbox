<?php

namespace Fr3on\Inbox\Testing;

use Fr3on\Inbox\Storage\InboxStore;
use PHPUnit\Framework\Assert as PHPUnit;

trait InboxAssertions
{
    /**
     * Assert that a notification was intercepted in the Inbox.
     */
    public function assertInboxHas(string $notificationClass, int $count = 1): void
    {
        $store = app(InboxStore::class);
        $notifications = $store->all(1000);
        
        $foundCount = 0;
        foreach ($notifications as $n) {
            if ($n['notification_class'] === $notificationClass) {
                $foundCount++;
            }
        }

        PHPUnit::assertEquals(
            $count,
            $foundCount,
            "Expected to find {$count} intercepted notifications for [{$notificationClass}], but found {$foundCount}."
        );
    }

    /**
     * Assert that the Inbox is empty.
     */
    public function assertInboxEmpty(): void
    {
        $store = app(InboxStore::class);
        $notifications = $store->all(1);

        PHPUnit::assertEmpty($notifications, 'Expected the Inbox to be empty, but it contains notifications.');
    }

    /**
     * Clear the Inbox.
     */
    public function clearInbox(): void
    {
        app(InboxStore::class)->clear();
    }
}

<?php

namespace Fr3on\Inbox\Tests\Feature;

use Fr3on\Inbox\Storage\InboxStore;
use Fr3on\Inbox\Tests\TestCase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class MockNotification extends Notification
{
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Test Subject')
            ->line('Test Body');
    }

    public function toArray($notifiable)
    {
        return [
            'subject' => 'Test Subject',
            'message' => 'Test Data',
        ];
    }
}

class InterceptionTest extends TestCase
{
    public function test_it_captures_notifications_and_stores_them_in_sqlite()
    {
        $store = app(InboxStore::class);
        $store->clear();

        $notifiable = new class
        {
            use Notifiable;

            public $id = 1;

            public function getKey()
            {
                return 1;
            }
        };

        NotificationFacade::send($notifiable, new MockNotification);

        $notifications = $store->all();

        $this->assertCount(2, $notifications);
        $this->assertContains($notifications[0]['channel'], ['mail', 'database']);
        $this->assertEquals('Test Subject', $notifications[0]['summary']);
    }

    public function test_it_detects_console_environment()
    {
        $store = app(InboxStore::class);
        $store->clear();

        app()->bind('request', fn () => null);

        $notifiable = NotificationFacade::route('mail', 'test@example.com');
        $notifiable->notify(new MockNotification);

        $notifications = $store->all();
        $this->assertEquals('console', $notifications[0]['environment']);
    }
}

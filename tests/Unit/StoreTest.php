<?php

namespace Fr3on\Inbox\Tests\Unit;

use Fr3on\Inbox\Storage\InboxStore;
use Fr3on\Inbox\Tests\TestCase;

class StoreTest extends TestCase
{
    public function test_it_creates_schema_on_initialization()
    {
        $path = tempnam(sys_get_temp_dir(), 'inbox_test');
        $store = new InboxStore($path);

        // Trigger lazy loading of PDO
        $store->all();

        $this->assertFileExists($path);

        @unlink($path);
    }

    public function test_it_correctly_handles_serialization_of_payload()
    {
        $store = app(InboxStore::class);
        $store->clear();

        $payload = ['foo' => 'bar', 'nested' => ['a' => 1]];

        $store->store([
            'id' => 'test-id',
            'channel' => 'mail',
            'summary' => 'Test',
            'payload' => $payload,
            'notification_class' => 'TestNotif',
            'notifiable_type' => 'User',
            'notifiable_id' => '1',
            'environment' => 'web',
            'created_at' => now(),
        ]);

        $stored = $store->find('test-id');
        $this->assertEquals($payload, $stored['payload']);
    }
}

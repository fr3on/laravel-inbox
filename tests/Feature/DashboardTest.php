<?php

namespace Fr3on\Inbox\Tests\Feature;

use Fr3on\Inbox\Storage\InboxStore;
use Fr3on\Inbox\Tests\TestCase;
use Illuminate\Support\Facades\Gate;

class DashboardTest extends TestCase
{
    public function test_it_blocks_access_to_dashboard_when_disabled()
    {
        config(['inbox.enabled' => false]);

        $response = $this->get('/inbox');

        $response->assertStatus(403);
    }

    public function test_it_blocks_access_when_gate_is_configured_and_fails()
    {
        config(['inbox.enabled' => true]);
        config(['inbox.gate' => 'view-inbox']);

        Gate::define('view-inbox', fn () => false);

        $response = $this->get('/inbox');

        $response->assertStatus(403);
    }

    public function test_it_allows_access_when_authorized()
    {
        config(['inbox.enabled' => true]);

        $response = $this->get('/inbox');

        $response->assertStatus(200);
        $response->assertSee('Laravel Inbox');
    }

    public function test_it_can_clear_all_notifications()
    {
        $store = app(InboxStore::class);
        $store->store([
            'id' => 'abc',
            'channel' => 'mail',
            'summary' => 'Test',
            'payload' => [],
            'notification_class' => 'Test',
            'notifiable_type' => 'User',
            'notifiable_id' => '1',
            'environment' => 'web',
            'created_at' => now(),
        ]);

        $this->assertCount(1, $store->all());

        $response = $this->post('/inbox/clear');

        $response->assertRedirect();
        $this->assertCount(0, $store->all());
    }
}

<?php

namespace Fr3on\Inbox\Tests;

use Fr3on\Inbox\InboxServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            InboxServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');

        // Ensure the inbox storage is isolated for tests
        config()->set('inbox.database_path', ':memory:');
    }
}

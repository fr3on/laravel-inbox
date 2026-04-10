<?php

namespace Fr3on\Inbox\Renderers;

class DatabaseRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'database';
    }

    public function summary(array $payload): string
    {
        return $payload['message'] ?? $payload['title'] ?? 'Database Notification';
    }

    public function view(): string
    {
        return 'inbox::renderers.database';
    }

    public function prepare(array $payload): array
    {
        return ['data' => $payload];
    }
}

<?php

namespace Fr3on\Inbox\Renderers;

class PushRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'push';
    }

    public function summary(array $payload): string
    {
        return $payload['title'] ?? $payload['body'] ?? 'Push Notification';
    }

    public function view(): string
    {
        return 'inbox::renderers.push';
    }

    public function prepare(array $payload): array
    {
        return [
            'title' => $payload['title'] ?? $payload['notification']['title'] ?? 'Notification',
            'body' => $payload['body'] ?? $payload['notification']['body'] ?? '',
            'icon' => $payload['icon'] ?? null,
            'data' => $payload['data'] ?? [],
        ];
    }
}

<?php

namespace Fr3on\Inbox\Renderers;

class SlackRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'slack';
    }

    public function summary(array $payload): string
    {
        return $payload['content'] ?? $payload['text'] ?? 'Slack Message';
    }

    public function view(): string
    {
        return 'inbox::renderers.slack';
    }

    public function prepare(array $payload): array
    {
        return [
            'content' => $payload['content'] ?? $payload['text'] ?? '',
            'blocks' => $payload['blocks'] ?? [],
            'channel' => $payload['channel'] ?? null,
        ];
    }
}

<?php

namespace Fr3on\Inbox\Renderers;

class DiscordRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'discord';
    }

    public function summary(array $payload): string
    {
        return $payload['content'] ?? ($payload['embeds'][0]['title'] ?? 'Discord Message');
    }

    public function view(): string
    {
        return 'inbox::renderers.discord';
    }

    public function prepare(array $payload): array
    {
        return [
            'content' => $payload['content'] ?? '',
            'embeds' => $payload['embeds'] ?? [],
            'username' => $payload['username'] ?? 'Laravel Bot',
        ];
    }
}

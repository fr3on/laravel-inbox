<?php

namespace Fr3on\Inbox\Renderers;

class MailRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'mail';
    }

    public function summary(array $payload): string
    {
        return $payload['subject'] ?? 'No Subject';
    }

    public function view(): string
    {
        return 'inbox::renderers.mail';
    }

    public function prepare(array $payload): array
    {
        return [
            'subject' => $payload['subject'] ?? '(No Subject)',
            'greeting' => $payload['greeting'] ?? null,
            'introLines' => $payload['introLines'] ?? [],
            'outroLines' => $payload['outroLines'] ?? [],
            'actionText' => $payload['actionText'] ?? null,
            'actionUrl' => $payload['actionUrl'] ?? null,
            'level' => $payload['level'] ?? 'info',
        ];
    }
}

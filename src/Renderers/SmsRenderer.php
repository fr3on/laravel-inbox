<?php

namespace Fr3on\Inbox\Renderers;

class SmsRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'sms';
    }

    public function summary(array $payload): string
    {
        return $payload['content'] ?? 'SMS Message';
    }

    public function view(): string
    {
        return 'inbox::renderers.sms';
    }

    public function prepare(array $payload): array
    {
        return [
            'content' => $payload['content'] ?? '',
            'to' => $payload['to'] ?? 'Unknown Recipient',
            'from' => $payload['from'] ?? null,
        ];
    }
}

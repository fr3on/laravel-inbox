<?php

namespace Fr3on\Inbox\Renderers;

class WhatsAppRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'whatsapp';
    }

    public function summary(array $payload): string
    {
        return $payload['content'] ?? 'WhatsApp Message';
    }

    public function view(): string
    {
        return 'inbox::renderers.whatsapp';
    }

    public function prepare(array $payload): array
    {
        return [
            'content' => $payload['content'] ?? '',
            'to' => $payload['to'] ?? 'Unknown',
            'from' => $payload['from'] ?? null,
        ];
    }
}

<?php

namespace Fr3on\Inbox\Renderers;

class RawRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'raw';
    }

    public function summary(array $payload): string
    {
        return 'Raw payload';
    }

    public function view(): string
    {
        return 'inbox::renderers.raw';
    }

    public function prepare(array $payload): array
    {
        return ['payload' => $payload];
    }
}

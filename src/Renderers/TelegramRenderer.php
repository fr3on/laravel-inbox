<?php

namespace Fr3on\Inbox\Renderers;

class TelegramRenderer implements ChannelRenderer
{
    public function handles(): string
    {
        return 'telegram';
    }

    public function summary(array $payload): string
    {
        return $payload['text'] ?? $payload['content'] ?? 'Telegram Message';
    }

    public function view(): string
    {
        return 'inbox::renderers.telegram';
    }

    public function prepare(array $payload): array
    {
        return [
            'content' => $payload['text'] ?? $payload['content'] ?? '',
            'buttons' => $payload['buttons'] ?? $payload['reply_markup']['inline_keyboard'] ?? [],
            'chat_id' => $payload['chat_id'] ?? 'Unknown',
        ];
    }
}

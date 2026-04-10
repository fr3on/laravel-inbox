<?php

namespace Fr3on\Inbox\Renderers;

interface ChannelRenderer
{
    /**
     * The channel name this renderer handles.
     */
    public function handles(): string;

    /**
     * Human-readable summary for the sidebar list item.
     */
    public function summary(array $payload): string;

    /**
     * Blade view name for the full preview panel.
     */
    public function view(): string;

    /**
     * Prepare the payload for the view.
     */
    public function prepare(array $payload): array;
}

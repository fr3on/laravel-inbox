<?php

namespace Fr3on\Inbox\Renderers;

class RendererManager
{
    protected array $renderers = [];

    public function __construct() {}

    /**
     * Register a new renderer for a channel.
     */
    public function extend(string $channel, string $rendererClass): self
    {
        $this->renderers[$channel] = $rendererClass;

        return $this;
    }

    /**
     * Resolve the renderer for a given channel.
     */
    public function find(string $channel): ChannelRenderer
    {
        $class = $this->renderers[$channel] ?? RawRenderer::class;

        return new $class;
    }

    /**
     * Get all registered renderers.
     */
    public function all(): array
    {
        return $this->renderers;
    }
}

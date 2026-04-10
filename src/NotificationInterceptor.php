<?php

namespace Fr3on\Inbox;

use Fr3on\Inbox\Storage\InboxStore;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Support\Str;
use ReflectionClass;

class NotificationInterceptor
{
    public function __construct(
        protected InboxStore $store
    ) {}

    public function handle(NotificationSending $event): bool
    {
        if (! $this->shouldIntercept($event->channel)) {
            return true;
        }

        $payload = $this->extractPayload($event);
        $environment = $this->detectEnvironment();

        $routing = [];
        $notifiableId = null;

        if ($event->notifiable instanceof AnonymousNotifiable) {
            $routing = $event->notifiable->routes;
        } else {
            $notifiableId = method_exists($event->notifiable, 'getKey') ? $event->notifiable->getKey() : null;
        }

        $this->store->store([
            'id' => (string) Str::uuid(),
            'channel' => $event->channel,
            'notifiable_type' => get_class($event->notifiable),
            'notifiable_id' => $notifiableId,
            'notifiable_routing' => $routing,
            'notification_class' => get_class($event->notification),
            'summary' => $this->generateSummary($event->channel, $payload, $event->notification),
            'payload' => $payload,
            'environment' => $environment,
        ]);

        return config('inbox.mode') === 'passthrough';
    }

    protected function shouldIntercept(string $channel): bool
    {
        $intercept = config('inbox.intercept', ['*']);

        if (in_array('*', $intercept)) {
            return true;
        }

        return in_array($channel, $intercept);
    }

    protected function extractPayload(NotificationSending $event): array
    {
        $notification = $event->notification;
        $notifiable = $event->notifiable;
        $channel = $event->channel;

        // Try to call the specific to{Channel} method
        $method = 'to'.Str::studly($channel);

        if (method_exists($notification, $method)) {
            $data = $notification->$method($notifiable);

            return $this->serializeData($data);
        }

        // Fallback to toArray
        if (method_exists($notification, 'toArray')) {
            return $notification->toArray($notifiable);
        }

        return [];
    }

    protected function serializeData($data): array
    {
        if (is_array($data)) {
            return $data;
        }

        if (is_object($data)) {
            // Special handling for common Laravel notification message types
            if (method_exists($data, 'toArray')) {
                return $data->toArray();
            }

            // Fallback: use reflection to get public properties
            $reflect = new ReflectionClass($data);
            $props = $reflect->getProperties(\ReflectionProperty::IS_PUBLIC);
            $result = [];
            foreach ($props as $prop) {
                $result[$prop->getName()] = $prop->getValue($data);
            }

            return $result;
        }

        return ['content' => $data];
    }

    protected function detectEnvironment(): string
    {
        if (app()->runningInConsole()) {
            return 'console';
        }

        return 'web';
    }

    protected function generateSummary(string $channel, array $payload, $notification): string
    {
        // Try to get subject from payload
        if (isset($payload['subject'])) {
            return $payload['subject'];
        }

        if (isset($payload['title'])) {
            return $payload['title'];
        }

        if (isset($payload['content']) && is_string($payload['content'])) {
            return Str::limit($payload['content'], 50);
        }

        return class_basename($notification);
    }
}

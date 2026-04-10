<?php

namespace Fr3on\Inbox;

use Fr3on\Inbox\Renderers\DatabaseRenderer;
use Fr3on\Inbox\Renderers\DiscordRenderer;
use Fr3on\Inbox\Renderers\MailRenderer;
use Fr3on\Inbox\Renderers\PushRenderer;
use Fr3on\Inbox\Renderers\RendererManager;
use Fr3on\Inbox\Renderers\SlackRenderer;
use Fr3on\Inbox\Renderers\SmsRenderer;
use Fr3on\Inbox\Renderers\TelegramRenderer;
use Fr3on\Inbox\Renderers\WhatsAppRenderer;
use Fr3on\Inbox\Storage\InboxStore;
use Fr3on\Inbox\Commands\InboxClearCommand;
use Fr3on\Inbox\Commands\InboxStatsCommand;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class InboxServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/inbox.php', 'inbox');

        $this->app->singleton(InboxStore::class, function ($app) {
            return new InboxStore(
                $app->make('config')->get('inbox.database_path', storage_path('inbox.sqlite'))
            );
        });

        $this->app->singleton(RendererManager::class, function () {
            return (new RendererManager)
                ->extend('mail', MailRenderer::class)
                ->extend('sms', SmsRenderer::class)
                ->extend('vonage', SmsRenderer::class)
                ->extend('twilio', SmsRenderer::class)
                ->extend('database', DatabaseRenderer::class)
                ->extend('slack', SlackRenderer::class)
                ->extend('telegram', TelegramRenderer::class)
                ->extend('discord', DiscordRenderer::class)
                ->extend('push', PushRenderer::class)
                ->extend('whatsapp', WhatsAppRenderer::class);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/inbox.php' => config_path('inbox.php'),
            ], 'inbox-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/inbox'),
            ], 'inbox-views');

            $this->commands([
                InboxClearCommand::class,
                InboxStatsCommand::class,
            ]);
        }

        if (config('inbox.enabled', $this->app->isLocal())) {
            $this->registerInterceptor();
            $this->registerRoutes();
        }

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'inbox');

        // Register the Pulse card if the environment allows it
        if (class_exists(\Laravel\Pulse\Pulse::class)) {
            \Livewire\Livewire::component('inbox-pulse-card', \Fr3on\Inbox\Pulse\InboxPulseCard::class);
        }
    }

    /**
     * Register the notification interceptor.
     */
    protected function registerInterceptor(): void
    {
        Event::listen(NotificationSending::class, NotificationInterceptor::class);
    }

    /**
     * Register the Inbox routes.
     */
    protected function registerRoutes(): void
    {
        Route::group([
            'prefix' => config('inbox.path', 'inbox'),
            'namespace' => 'Fr3on\Inbox\Http\Controllers',
            'middleware' => config('inbox.middleware', ['web']),
        ], function () {
            $this->loadRoutesFrom(__DIR__.'/../routes/inbox.php');
        });
    }
}

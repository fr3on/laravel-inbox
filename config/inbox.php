<?php

return [
    /**
     * Set to true to enable notification interception.
     * By default, it follows app()->isLocal().
     */
    'enabled' => env('INBOX_ENABLED', true),

    /**
     * Interception mode.
     * 'suppress' = don't send the real notification.
     * 'passthrough' = send the real notification after capturing it.
     */
    'mode' => env('INBOX_MODE', 'suppress'),

    /**
     * List of channels to intercept.
     * Use ['*'] to intercept all channels.
     */
    'intercept' => ['*'],

    /**
     * Dashboard URL path.
     */
    'path' => 'inbox',

    /**
     * Middleware for the dashboard routes.
     */
    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Gate
    |--------------------------------------------------------------------------
    |
    | If you would like to use a Laravel Gate to control access to the
    | dashboard, you can specify the name of the gate here.
    |
    */
    'gate' => null,

    /**
     * Absolute path to the SQLite database for storage.
     */
    'database_path' => storage_path('inbox.sqlite'),

    /**
     * Prune notifications older than this many days.
     */
    'prune_after_days' => 2,
];

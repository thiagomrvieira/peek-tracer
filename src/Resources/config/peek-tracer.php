<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable Peek Tracer
    |--------------------------------------------------------------------------
    |
    | Enable or disable Peek Tracer globally.
    |
    */
    'enabled' => env('PEEK_TRACER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Auto Register Middleware
    |--------------------------------------------------------------------------
    |
    | If true, automatically registers the middleware in the 'web' group.
    | If false, you will need to manually register the middleware.
    |
    */
    'auto_register_middleware' => true,

    /*
    |--------------------------------------------------------------------------
    | Environments
    |--------------------------------------------------------------------------
    |
    | List of environments where Peek Tracer should be active.
    |
    */
    'environments' => ['local', 'development'],

    /*
    |--------------------------------------------------------------------------
    | Hidden Data Fields
    |--------------------------------------------------------------------------
    |
    | Fields that should be hidden from the debugger for security.
    |
    */
    'hide_data_fields' => ['password', 'token', 'secret', 'api_key', 'credentials'],

    /*
    |--------------------------------------------------------------------------
    | UI Settings
    |--------------------------------------------------------------------------
    |
    | Debugger appearance settings.
    |
    */
    'ui' => [
        'position' => 'bottom',
        'theme' => 'dark',
        'max_height' => '30vh'
    ]
];
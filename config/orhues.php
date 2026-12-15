<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin account
    |--------------------------------------------------------------------------
    |
    | Credentials for the account AdminUserSeeder provisions. The password is
    | only applied when the user is first created, so re-seeding never resets
    | a password that was rotated afterwards. Leave unset to skip the seeder.
    |
    */

    'admin_email' => env('ADMIN_EMAIL'),

    'admin_password' => env('ADMIN_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Maintenance mode
    |--------------------------------------------------------------------------
    |
    | Shows the 503 page to everyone, on the public site and on /admin alike.
    | Opening any URL with ?preview=MAINTENANCE_KEY sets a cookie that unlocks
    | both for `cookie_days`. Leave the key blank and the switch is ignored, so
    | a half-filled .env can never lock everyone out.
    |
    */

    'maintenance' => [

        'enabled' => (bool) env('MAINTENANCE_MODE', false),

        'key' => env('MAINTENANCE_KEY'),

        'param' => env('MAINTENANCE_PARAM', 'preview'),

        'cookie' => 'orhues_preview',

        'cookie_days' => 30,

    ],

];

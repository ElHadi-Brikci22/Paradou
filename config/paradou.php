<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Version
    |--------------------------------------------------------------------------
    */
    'version' => env('APP_VERSION', 'v1.0'),

    /*
    |--------------------------------------------------------------------------
    | Legacy MSK Source Directory (Optional)
    |--------------------------------------------------------------------------
    | Optional path to an external MSK-DRY-PLUS folder for flat-file rubrics
    | and legacy images. When unset or unavailable, storage/app/db and
    | storage/app/Menu/0/2 are used automatically.
    */
    'legacy_source_dir' => env('PARADOU_LEGACY_SOURCE_DIR', null),

    /*
    |--------------------------------------------------------------------------
    | Automatic Inactivity Logout
    |--------------------------------------------------------------------------
    | When enabled, AutoLogoutOnInactivity terminates idle sessions after
    | 2 minutes for admins and 10 minutes for cashiers.
    */
    'auto_logout_enabled' => env('AUTO_LOGOUT_ENABLED', false),
];

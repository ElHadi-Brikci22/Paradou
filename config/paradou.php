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

    /*
    |--------------------------------------------------------------------------
    | Offline Hardware-Bound Licensing (Ed25519)
    |--------------------------------------------------------------------------
    | When license_enforced is true, the application requires a valid signed
    | PARADOU1 license key bound to this machine's hardware ID.
    */
    'license_enforced' => env('PARADOU_LICENSE_ENFORCED', false),
    'license_public_key' => env('PARADOU_LICENSE_PUBLIC_KEY', 'nPuxrvgiylPTwE5Z7pcciCBpQL/xwH5x4ctffNVEFC0='),
];

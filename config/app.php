<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    // 'url' => env('APP_URL', 'http://localhost:4200'),
    // 'url' => env('APP_URL', 'https://ncis.konza.go.ke'),
    // 'url' => env('APP_URL', 'https://ncis.coffeeboard.go.ke'),
    'url' => env('APP_URL', 'https://test-ncis.coffeeboard.go.ke'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    // 'timezone' => 'UTC',
    'timezone' => 'Africa/Nairobi',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],





    /*
    |===========================================================================
    | Files_Storage_Paths
    |===========================================================================
    */
    'paths' => [
        'file_upload' => env('APP_UPLOADS', '/uploads/'),
        'file_download' => env('APP_DOWNLOADS', '/storage/uploads/'),
    ],


    /*
    |===========================================================================
    | PESAFLOW
    |===========================================================================
    */
    'PESAFLOW' => [
        'key' => env('PESAFLOW_KEY', 'QrfH7T7Y6r0fTSlb'),
        'secret' => env('PESAFLOW_SECRET', 'HOVVvKaN+IG8nFvWWfwu6ePtOhDBogkq'),
        'api_client_id' => env('PESAFLOW_API_CLIENT_ID', 202),
        'service_id' => env('PESAFLOW_SERVICE_ID', 5548595), //Other_Income
        'url' => env('PESAFLOW_URL', 'https://payments.ecitizen.go.ke/PaymentAPI/iframev2.1.php'),
        'base_url' => env('PESAFLOW_BASE_URL', 'https://payments.ecitizen.go.ke'),
    ],


    /*
    |===========================================================================
    | ARC_GIS
    |===========================================================================
    */
    'ARC_GIS' => [
        'base_url' => env('GIS_BASE_URL', 'https://gis.konza.go.ke'),
        'username' => env('GIS_USERNAME', 'kotda_oss_api_access'),
        'password' => env('GIS_PASSWORD', 'TqFe>N&{Y3Ke7;xg'),
    ],


];

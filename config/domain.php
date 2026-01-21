<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Domain
    |--------------------------------------------------------------------------
    |
    | Always use defined default domain here for every undefined server.
    | Make sure default domain here as one of use domain in env('USE_DOMAIN')
    | e.g. "global"
    |
    */
    'default' => env('DEFAULT_DOMAIN', 'global'),

    /*
    |--------------------------------------------------------------------------
    | Use Domain
    |--------------------------------------------------------------------------
    |
    | Determine available domain to use, prevent server check unnecessary server
    | that not supposed accessed by specific server. Allowing a domain to work
    | with single server only, such as "china" server only available to work with
    | server inside china domain only.
    | e.g. "global,china"
    |
    */
    'use' => explode(',', str_replace(' ', '', env('USE_DOMAIN', 'global'))),

    /*
    |--------------------------------------------------------------------------
    | Global Domain
    |--------------------------------------------------------------------------
    |
    | Global domain used to rest the world except listed in this file.
    |
    */
    'global' => [
        /**
         * Authentication details
         */
        'auth' => [
            /**
             * Super admin username for authentication
             */
            'username' => env('GLOBAL_SSO_SUPER_USERNAME', null),

            /**
             * Super admin password for authentication
             */
            'password' => env('GLOBAL_SSO_SUPER_PASSWORD', null),

            /**
             * Interim auth key
             */
            'interim_key' => env('GLOBAL_INTERIM_AUTH_KEY', null),
        ],

        /**
         * JWT Url
         */
        'jwt' => env('GLOBAL_JWT_API_BASEURL', null),

        /**
         * SSO Url
         */
        'sso' => env('GLOBAL_SSO_API_BASEURL', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | China Domain
    |--------------------------------------------------------------------------
    |
    | China domain used for china region only.
    |
    */
    'china' => [
        /**
         * Authentication details
         */
        'auth' => [
            /**
             * Super admin username for authentication
             */
            'username' => env('CHINA_SSO_SUPER_USERNAME', null),

            /**
             * Super admin password for authentication
             */
            'password' => env('CHINA_SSO_SUPER_PASSWORD', null),

            /**
             * Interim auth key
             */
            'interim_key' => env('CHINA_INTERIM_AUTH_KEY', null),
        ],

        /**
         * JWT Url
         */
        'jwt' => env('CHINA_JWT_API_BASEURL', null),

        /**
         * SSO Url
         */
        'sso' => env('CHINA_SSO_API_BASEURL', null),
    ],
];

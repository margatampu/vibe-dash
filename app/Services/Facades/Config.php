<?php

namespace App\Services\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Services\Helpers\Config server(string|null $server)
 * @method static string url(string $name)
 * @method static string auth(string $name)
 *
 * @see \App\Services\Helpers\Config
 */
class Config extends Facade
{
    /**
     * Get a schema builder instance for the default connection.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'App\Services\Helpers\Config';
    }
}

<?php

namespace App\Services\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed default(mixed $arrOrVariable, null|mixed $keyOrDefault, null|mixed $default)
 * @method static mixed defaultDateTime(mixed $arrOrVariable, null|mixed $keyOrDefault, null|mixed $default)
 *
 * @see \App\Services\Helpers\Value
 */
class Value extends Facade
{
    /**
     * Get a schema builder instance for the default connection.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'App\Services\Helpers\Value';
    }
}

<?php

namespace App\Services\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \App\Services\Helpers\DateTime fixDateTime(mixed $dateTime)
 * @method static \App\Services\Helpers\DateTime localTimezone()
 * @method static \App\Services\Helpers\DateTime utcTimezone()
 * @method static \App\Services\Helpers\DateTime now()
 * @method static \App\Services\Helpers\DateTime oneYearFromNow()
 * @method static \Carbon\Carbon toCarbon()
 * @method static array toArray()
 * @method static string toDateString()
 * @method static string toTimeString(string $unitPrecision = 'second')
 * @method static string toDateTimeString(string $unitPrecision = 'second')
 * @method static string toDayDateTimeString()
 *
 * @see \App\Services\Helpers\DateTime
 */
class DateTime extends Facade
{
    /**
     * Get a schema builder instance for the default connection.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'App\Services\Helpers\DateTime';
    }
}

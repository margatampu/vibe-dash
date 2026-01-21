<?php

namespace App\Services\Helpers;

use App\Services\Exceptions\ConfigurationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DateTime
{
    /**
     * Hold the date time.
     */
    protected Carbon $dateTime;

    /**
     * Hold the timezone value.
     */
    protected string $timezone = 'UTC';

    /**
     * Setup date time data to Carbon date type
     *
     *
     * @throws ConfigurationException
     */
    protected function setupDateTime(mixed $dateTime): void
    {
        if (is_null($dateTime)) {
            throw new ConfigurationException('Date Time cannot be null.');
        }

        // If param is a string, convert to carbon
        if (is_string($dateTime)) {
            $this->dateTime = Carbon::parse($dateTime);
        }

        // If date extracted as an array
        if (is_array($dateTime)) {
            if (array_key_exists('date', $dateTime) && array_key_exists('timezone', $dateTime)) {
                $this->dateTime = Carbon::parse($dateTime['date'], $dateTime['timezone']);
            }
        }

        // Assign if date time already in Carbon type
        if ($dateTime instanceof Carbon) {
            $this->dateTime = $dateTime;
        }
    }

    /**
     * Fixing date time before use it
     *
     * @throws ConfigurationException
     */
    public function fixDateTime(mixed $dateTime): static
    {
        $this->setupDateTime($dateTime);

        return $this;
    }

    /**
     * Convert date time to user local time
     *
     *
     * @example
     *    ```
     *    echo DateTime::localTimezone();
     *    ```
     */
    public function localTimezone(): static
    {

        // TODO: Move timezone function from SsoGuard file
        $this->timezone = Auth::timezone();

        return $this;
    }

    /**
     * Convert date time to utc time
     *
     *
     * @example
     *   ```
     *   echo DateTime::utcTimezone();
     *   ```
     */
    public function utcTimezone(): static
    {
        $this->timezone = config('app.timezone');

        return $this;
    }

    /**
     * Do carbon now
     *
     *
     * @example
     *  ```
     *  echo DateTime::now();
     *  ```
     */
    public function now(): static
    {
        $this->dateTime = Carbon::now();

        return $this;
    }

    /**
     * Do carbon now but one year later
     *
     *
     * @example
     *   ```
     *   echo DateTime::oneYearFromNow();
     *   ```
     */
    public function oneYearFromNow(): static
    {
        $this->dateTime = Carbon::now()->addYear();

        return $this;
    }

    /**
     * Return date time as an array
     *
     *
     * @example
     *  ```
     *  echo DateTime::now()->toCarbon();
     *  ```
     */
    public function toCarbon(): Carbon
    {
        return $this->dateTime->setTimezone($this->timezone);
    }

    /**
     * Return date time as an array
     *
     *
     * @example
     *  ```
     *  echo DateTime::now()->toArray();
     *  ```
     */
    public function toArray(): array
    {
        $newDateFormat = [];
        $newDateFormat['date'] = $this->dateTime->setTimezone($this->timezone)->toDateTimeString();
        $newDateFormat['timezone_type'] = 3;
        $newDateFormat['timezone'] = $this->dateTime->setTimezone($this->timezone)->format('T');

        return $newDateFormat;
    }

    /**
     * Format the instance as date
     *
     * @example
     * ```
     * echo DateTime::now()->toDateString();
     * ```
     */
    public function toDateString(): string
    {
        return $this->dateTime->setTimezone($this->timezone)->toDateString();
    }

    /**
     * Format the instance as time
     *
     * @example
     * ```
     * echo DateTime::now()->toTimeString();
     * ```
     */
    public function toTimeString(string $unitPrecision = 'second'): string
    {
        return $this->dateTime->setTimezone($this->timezone)->toTimeString($unitPrecision);
    }

    /**
     * Format the instance as date and time
     *
     * @example
     * ```
     * echo DateTime::now()->toDateTimeString();
     * ```
     */
    public function toDateTimeString(string $unitPrecision = 'second'): string
    {
        return $this->dateTime->setTimezone($this->timezone)->toDateTimeString($unitPrecision);
    }

    /**
     * Format the instance with day, date and time
     *
     * @example
     * ```
     * echo DateTime::now()->toDayDateTimeString();
     * ```
     */
    public function toDayDateTimeString(): string
    {
        return $this->dateTime->setTimezone($this->timezone)->toDayDateTimeString();
    }
}

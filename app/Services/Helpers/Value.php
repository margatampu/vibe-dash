<?php

namespace App\Services\Helpers;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Facades\DateTime;

class Value
{
    /**
     * Define default value if value empty or key of an array is not exist
     *
     *
     * @return mixed|null
     *
     * @throws ConfigurationException
     */
    public function default(array|string $arrOrVariable, mixed $keyOrDefault = null, mixed $default = null): mixed
    {
        if (is_array($arrOrVariable)) {
            if ($keyOrDefault === null) {
                throw new ConfigurationException('key cannot be null');
            }

            if (! array_key_exists($keyOrDefault, $arrOrVariable)) {
                return $default;
            }

            // Return default if array element empty
            return (! $arrOrVariable[$keyOrDefault] || $arrOrVariable[$keyOrDefault] == []) ? $default : $arrOrVariable[$keyOrDefault];
        }

        // Return default if variable empty
        return $arrOrVariable ?? $keyOrDefault;
    }

    /**
     * Define default value for date time only
     *
     *
     * @return mixed|null
     *
     * @throws ConfigurationException
     */
    public function defaultDateTime(array|string $arrOrVariable, mixed $keyOrDefault = null, mixed $default = null): mixed
    {
        $dateTime = $this->default($arrOrVariable, $keyOrDefault, $default);

        return $dateTime ? DateTime::fixDateTime($dateTime)->toArray() : $default;
    }
}

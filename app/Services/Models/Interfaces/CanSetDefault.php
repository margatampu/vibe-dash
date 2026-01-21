<?php

namespace App\Services\Models\Interfaces;

use App\Services\Exceptions\ConfigurationException;

interface CanSetDefault
{
    /**
     * Set Defaults value to model attributes.
     */
    public function setupDefaults(): array;

    /**
     * Set values to attribute using defaults value setup before
     *
     * @throws ConfigurationException
     */
    public function setValues($attributes): void;
}

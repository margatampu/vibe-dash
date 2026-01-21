<?php

namespace App\Services\Models\Traits;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Facades\Value;
use Illuminate\Database\Eloquent\Model;

trait CanSetDefault
{
    /**
     * Set Defaults value to model attributes.
     */
    public function setupDefaults(): array
    {
        $defaultsValue = [];
        foreach ($this->fillable as $field) {
            $defaultsValue[$field] = ['default', null];
        }

        return $defaultsValue;
    }

    /**
     * Set values to attribute using defaults value setup before
     *
     * @throws ConfigurationException
     */
    public function setValues($attributes): void
    {
        // Assign given value to attributes
        $this->attributes = $attributes;

        foreach ($this->setupDefaults() as $key => $value) {
            $this->{$key} = Value::{$value[0]}($attributes, $key, $value[1]);
        }
    }
}

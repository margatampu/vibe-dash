<?php

namespace App\Services\Models\Traits;

use App\Services\Exceptions\ConfigurationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use stdClass;

trait CanCreate
{
    /**
     * Create is static method to help creating model.
     *
     * @throws ConfigurationException
     */
    public static function create(mixed $data = '{}'): mixed
    {
        if (is_array($data)) {
            return new self($data);
        }

        if ($data instanceof stdClass) {
            return new self(json_decode(json_encode($data, true), true));
        }

        if (json_validate($data)) {
            return new self(json_decode($data, true));
        }

        if ($data instanceof Collection) {
            return new self($data->toArray());
        }

        throw new ConfigurationException('unmatched given data');
    }
}

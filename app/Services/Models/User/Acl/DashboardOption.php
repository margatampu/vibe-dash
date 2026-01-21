<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Constants\OnOffOptions;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanDisplayDesignatedValues;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class DashboardOption extends Model implements CanDisplayDesignatedValues, CanSetDefaultInterface
{
    use CanCreate, CanSetDefault, OnOffOptions;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['optionReport'];

    /**
     * Create a new Eloquent model instance.
     *
     * @throws ConfigurationException
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Define default values
        if (empty($attributes)) {
            $this->optionReport = self::OPTION_OFF;
        } else {
            $this->setValues($attributes);
        }
    }

    /**
     * Set Defaults value to model attributes.
     */
    public function setupDefaults(): array
    {
        return [
            'optionReport' => ['default', self::OPTION_OFF],
        ];
    }

    /**
     * Return all available attribute label as array for options
     */
    public static function getAllAttributeLabels(): array
    {
        return [
            'optionReport' => 'Global Report Option',
        ];
    }

    /**
     * Return all available attributes designated values
     */
    public static function getAllAttributeDesignatedValues(): array
    {
        return [
            self::OPTION_OFF => 'Off',
            self::OPTION_ON => 'On',
        ];
    }

    /**
     * Return all available designated values as string label
     */
    public static function getAllAttributesDesignatedLabels(int $values): string
    {
        return match (true) {
            $values == self::OPTION_ON => 'On',
            default => 'Off',
        };
    }
}

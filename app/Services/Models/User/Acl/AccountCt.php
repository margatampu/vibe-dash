<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Constants\ActiveStatus;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class AccountCt extends Model implements CanSetDefaultInterface
{
    use ActiveStatus, CanCreate, CanSetDefault;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'organization', 'class',
    ];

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
            $this->organization = self::STATUS_INACTIVE;
            $this->class = self::STATUS_INACTIVE;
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
            'organization' => ['default', self::STATUS_INACTIVE],
            'class' => ['default', self::STATUS_INACTIVE],
        ];
    }
}

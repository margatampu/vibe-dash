<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Constants\GrantedAccess;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class AclAccess extends Model implements CanSetDefaultInterface
{
    use CanCreate, CanSetDefault, GrantedAccess;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'access', 'roles',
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
            $this->access = [self::ACCESS_DENIED];
            $this->roles = [null];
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
            'access' => ['default', self::ACCESS_DENIED],
            'roles' => ['default', []],
        ];
    }
}

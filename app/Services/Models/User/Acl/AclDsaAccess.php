<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class AclDsaAccess extends AclAccess
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'access', 'roles', 'type',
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
            $this->type = 'main';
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
            'type' => ['default', 'main'],
        ];
    }
}

<?php

namespace App\Services\Models\User\Profile;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class Institution extends Model implements CanSetDefaultInterface
{
    use CanCreate, CanSetDefault;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code', 'is_active', 'is_mylesson_active', 'is_mylesson_prev_level', 'is_mylesson_teacher', 'plans', 'timezone',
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
            $this->code = '';
            $this->is_active = 0;
            $this->is_mylesson_active = 0;
            $this->is_mylesson_prev_level = 0;
            $this->is_mylesson_teacher = 0;
            $this->plans = '';
            $this->timezone = '';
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
            'code' => ['default', ''],
            'is_active' => ['default', 0],
            'is_mylesson_active' => ['default', 0],
            'is_mylesson_prev_level' => ['default', 0],
            'is_mylesson_teacher' => ['default', 0],
            'plans' => ['default', ''],
            'timezone' => ['default', ''],
        ];
    }
}

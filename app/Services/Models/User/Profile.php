<?php

namespace App\Services\Models\User;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use App\Services\Models\User\Profile\Institution;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class Profile extends Model implements CanSetDefaultInterface
{
    use CanCreate, CanSetDefault;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['avatar', 'email', 'fullname', 'institution'];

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
            $this->avatar = '';
            $this->email = '';
            $this->fullname = '';
            $this->institution = Institution::create([]);
        } else {
            $this->setValues($attributes);

            $this->institution = Institution::create($attributes['institution']);
        }
    }

    /**
     * Set Defaults value to model attributes.
     *
     * @throws ConfigurationException
     */
    public function setupDefaults(): array
    {
        return [
            'avatar' => ['default', ''],
            'email' => ['default', ''],
            'fullname' => ['default', ''],
            'institution' => ['default', Institution::create([])],
        ];
    }
}

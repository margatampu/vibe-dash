<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class Dashboard extends Model implements CanSetDefaultInterface
{
    use CanCreate, CanSetDefault;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uic', 'roles', 'server', 'access', 'options',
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
            $this->server = [config('domain.default')];
            $this->roles = [];
            $this->uic = [];
            $this->access = DashboardAccess::create([]);
        } else {
            $this->setValues($attributes);

            $this->access = DashboardAccess::create($attributes['access']);
            $this->options = DashboardOption::create($attributes['options']);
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
            'uic' => ['default', []],
            'roles' => ['default', []],
            'server' => ['default', [config('domain.default')]],
            'access' => ['default', DashboardAccess::create([])],
            'options' => ['default', DashboardOption::create([])],
        ];
    }

    /**
     * Check if roles is isset and not empty but not student either
     */
    public function isRolesNotStudent(): bool
    {
        return isset($this->roles[0]) && ! $this->roles[0] || $this->roles[0] == 'student';
    }

    /**
     * Get first server as active server
     *
     * @throws ConfigurationException
     */
    public function getFirstServer(): string
    {
        if (isset($this->server[0]) && $this->server[0]) {
            return $this->server[0];
        }

        throw new ConfigurationException('there is no server assigned yet');
    }
}

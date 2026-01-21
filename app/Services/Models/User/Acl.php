<?php

namespace App\Services\Models\User;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use App\Services\Models\User\Acl\Account;
use App\Services\Models\User\Acl\AclAccess;
use App\Services\Models\User\Acl\AclDsaAccess;
use App\Services\Models\User\Acl\Dashboard;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class Acl extends Model implements CanSetDefaultInterface
{
    use CanCreate, CanSetDefault;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['account', 'dashboard', 'dsa', 'etest', 'live', 'mna', 'ncw', 'portal', 'voucher'];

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
            $this->account = Account::create([]);
        } else {
            $this->setValues($attributes);

            $this->account = Account::create($attributes['account']);
            $this->dashboard = Dashboard::create($attributes['dashboard']);
            $this->dsa = AclDsaAccess::create($attributes['dsa']);
            $this->etest = AclAccess::create($attributes['etest']);
            $this->live = AclAccess::create($attributes['live']);
            $this->mna = AclAccess::create($attributes['mna']);
            $this->ncw = AclAccess::create($attributes['ncw']);
            $this->portal = AclAccess::create($attributes['portal']);
            $this->voucher = AclAccess::create($attributes['voucher']);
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
            'account' => ['default', Account::create([])],
            'dashboard' => ['default', Dashboard::create([])],
            'dsa' => ['default', AclAccess::create([])],
            'etest' => ['default', AclAccess::create([])],
            'live' => ['default', AclAccess::create([])],
            'mna' => ['default', AclAccess::create([])],
            'ncw' => ['default', AclAccess::create([])],
            'portal' => ['default', AclAccess::create([])],
            'voucher' => ['default', AclAccess::create([])],
        ];
    }

    /**
     * Check if roles in dashboard is not student
     */
    public function isDashboardRolesNotStudent(): bool
    {
        return $this->dashboard->isRolesNotStudent();
    }

    /**
     * Get first server as assigned server
     *
     * @throws ConfigurationException
     */
    public function getAssignedFirstServer(): string
    {
        return $this->dashboard->getFirstServer();
    }
}

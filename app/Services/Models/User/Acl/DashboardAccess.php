<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Constants\ReadWriteAccess;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Interfaces\CanDisplayDesignatedValues;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class DashboardAccess extends Model implements CanDisplayDesignatedValues, CanSetDefaultInterface
{
    use CanCreate, CanSetDefault, ReadWriteAccess;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'organisation', 'class', 'etest', 'student', 'voucher', 'billing', 'live', 'user', 'tca', 'globalEtest',
        'globalLiveMaterial', 'globalReport',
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
            $this->organisation = self::ACCESS_DENIED;
            $this->class = self::ACCESS_DENIED;
            $this->etest = self::ACCESS_DENIED;
            $this->student = self::ACCESS_DENIED;
            $this->voucher = self::ACCESS_DENIED;
            $this->billing = self::ACCESS_DENIED;
            $this->live = self::ACCESS_DENIED;
            $this->user = self::ACCESS_DENIED;
            $this->tca = self::ACCESS_DENIED;
            $this->globalEtest = self::ACCESS_DENIED;
            $this->globalLiveMaterial = self::ACCESS_DENIED;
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
            'organisation' => ['default', self::ACCESS_DENIED],
            'class' => ['default', self::ACCESS_DENIED],
            'etest' => ['default', self::ACCESS_DENIED],
            'student' => ['default', self::ACCESS_DENIED],
            'voucher' => ['default', self::ACCESS_DENIED],
            'billing' => ['default', self::ACCESS_DENIED],
            'live' => ['default', self::ACCESS_DENIED],
            'user' => ['default', self::ACCESS_DENIED],
            'tca' => ['default', self::ACCESS_DENIED],
            'globalEtest' => ['default', self::ACCESS_DENIED],
            'globalLiveMaterial' => ['default', self::ACCESS_DENIED],
            'globalReport' => ['default', self::ACCESS_DENIED],
        ];
    }

    /**
     * Return all available attribute label as array for options
     */
    public static function getAllAttributeLabels(): array
    {
        return [
            'globalEtest' => 'Global ETests',
            'globalLiveMaterial' => 'Global Live Coaching Resources',
            'globalReport' => 'Global Collections',
            'organisation' => 'Organizations',
            'class' => 'Class',
            'etest' => 'eTests',
            'student' => 'Students',
            'voucher' => 'Vouchers',
            'billing' => 'Billing',
            'live' => 'Live',
            'user' => 'User Management',
            'tca' => 'Test Computer Approval',
        ];
    }

    /**
     * Return all available attributes designated values
     */
    public static function getAllAttributeDesignatedValues(): array
    {
        return [
            self::ACCESS_DENIED => 'Disable',
            self::ACCESS_READ => 'Read Only',
            self::ACCESS_READ_WRITE => 'Read & Write',
        ];
    }

    /**
     * Return all available designated values as string label
     */
    public static function getAllAttributesDesignatedLabels(int $values): string
    {
        return match (true) {
            $values == self::ACCESS_READ => 'Read Only',
            $values == self::ACCESS_READ_WRITE => 'Read & Write',
            default => 'Disable',
        };
    }
}

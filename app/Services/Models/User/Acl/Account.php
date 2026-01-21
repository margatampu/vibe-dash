<?php

namespace App\Services\Models\User\Acl;

use AllowDynamicProperties;
use App\Services\Constants\ActiveStatus;
use App\Services\Constants\StudentTypes;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Facades\DateTime;
use App\Services\Models\Interfaces\CanSetDefault as CanSetDefaultInterface;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\Traits\CanSetDefault;
use Illuminate\Database\Eloquent\Model;

#[AllowDynamicProperties] class Account extends Model implements CanSetDefaultInterface
{
    use ActiveStatus, CanCreate, CanSetDefault, StudentTypes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active', 'expired_at', 'extended_at', 'force_change_avatar', 'force_change_password', 'is_ct_opened',
        'is_required_avatar', 'is_student_allow_download_certificate', 'registered_at', 'start_at',
        'trial_to_regular_at', 'type',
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
            $this->active = self::STATUS_ACTIVE;
            $this->expired_at = DateTime::oneYearFromNow();
            $this->extended_at = null;
            $this->force_change_avatar = 0;
            $this->force_change_password = 0;
            $this->is_ct_opened = 0;
            $this->is_required_avatar = 0;
            $this->is_student_allow_download_certificate = 0;
            $this->registered_at = null;
            $this->start_at = DateTime::now();
            $this->trial_to_regular_at = null;
            $this->type = self::TYPE_REGULAR;
        } else {
            $this->setValues($attributes);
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
            'active' => ['default', self::STATUS_ACTIVE],
            'expired_at' => ['defaultDateTime', null],
            'extended_at' => ['defaultDateTime', null],
            'force_change_avatar' => ['default', 0],
            'force_change_password' => ['default', 0],
            'is_ct_opened' => ['default', AccountCt::create([])],
            'is_required_avatar' => ['default', 0],
            'is_student_allow_download_certificate' => ['default', 0],
            'registered_at' => ['defaultDateTime', null],
            'start_at' => ['defaultDateTime', null],
            'trial_to_regular_at' => ['defaultDateTime', null],
            'type' => ['default', self::TYPE_REGULAR],
        ];
    }
}

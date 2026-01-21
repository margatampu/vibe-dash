<?php

namespace App\Services\Models;

use AllowDynamicProperties;
use App\Services\Exceptions\ConfigurationException;
use App\Services\Models\Traits\CanCreate;
use App\Services\Models\User\Acl;
use App\Services\Models\User\Profile;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[AllowDynamicProperties] class User extends Authenticatable implements CanResetPasswordContract
{
    use CanCreate, CanResetPassword, Notifiable;

    /**
     * Flagging if user is existing or not
     */
    protected bool $userExists = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['uic', 'username', 'password', 'email', 'acl', 'profile'];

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
            $this->acl = Acl::create([]);
            $this->profile = Profile::create([]);
        } else {
            $this->acl = Acl::create($attributes['acl']);
            $this->profile = Profile::create($attributes['profile']);

            $this->userExists = true;
        }
    }

    /**
     * Return true if user is existing and vice versa
     */
    public function isUserExist(): bool
    {
        return $this->userExists;
    }

    /**
     * Check if acl access is allowing user to log in
     */
    public function isUserAllowedToLogIn(): bool
    {
        return $this->acl->isDashboardRolesNotStudent();
    }

    /**
     * Get activated server as destination server
     */
    public function getDestinationFirstServer(): string
    {
        return $this->acl->getAssignedFirstServer();
    }
}

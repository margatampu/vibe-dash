<?php

namespace App\Services\Auth;

use Illuminate\Auth\GenericUser as LaravelGenericUser;
use Illuminate\Contracts\Auth\Authenticatable;

class GenericUser extends LaravelGenericUser implements Authenticatable
{
    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName(): string
    {
        return 'token';
    }

    //    /**
    //     * Set super admin token
    //     *
    //     * @param string $token
    //     * @return void
    //     */
    //    public function setSuperAdminToken(string $token): void
    //    {
    //        $this->superAdminToken = $token;
    //    }
    //
    //    /**
    //     * Get super admin token
    //     *
    //     * @return String
    //     */
    //    public function getSuperAdminToken()
    //    {
    //        return $this->superAdminToken;
    //    }

    /**
     * Set activated server
     */
    public function setActivatedServer(string $server): void
    {
        session(['active-server' => $server]);
    }

    /**
     * Get activated server
     */
    public function getActivatedServer(): string
    {
        return session('active-server');
    }
}

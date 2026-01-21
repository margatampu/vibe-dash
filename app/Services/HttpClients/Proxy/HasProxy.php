<?php

namespace App\Services\HttpClients\Proxy;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Facades\Config;
use App\Services\HttpClients\AdminUser;

trait HasProxy
{
    /**
     * List of auth shadowing SSO servers.
     */
    protected array $adminUsers = [];

    /**
     * Flagging to retrieve which server is found from last api call.
     */
    protected string $lastServerFound = '';

    /**
     * List of credentials used.
     */
    protected array $credentials = [];

    /**
     * Use one domain instead all domain exist
     */
    protected bool $stopWhenFound = true;

    /**
     * Pretend to be a super admin to bypass all authentication needed
     */
    protected bool $asSuperAdmin = false;

    /**
     * AuthMultiServer constructor.
     */
    public function __construct(array $httpClients, array $endpoints = [], array $configs = [])
    {
        foreach ($httpClients as $key => $httpClient) {
            $this->adminUsers[$key] = new AdminUser(
                $httpClient,
                (isset($endpoints[$key])) ? $endpoints[$key] : [],
                (isset($configs[$key])) ? $configs[$key] : []
            );
        }
    }

    /**
     * Retrieve last server found.
     */
    public function getLastServerFound(): string
    {
        return $this->lastServerFound;
    }

    /**
     * Resetting last server found.
     */
    private function resetLastServerFound(): void
    {
        $this->lastServerFound = '';
    }

    /**
     * Use super admin credentials, allow user act like super admin for several function
     *
     * @return $this
     *
     * @throws ConfigurationException
     */
    public function asSuperAdmin(): static
    {
        if (count($this->credentials)) {
            throw new ConfigurationException('credentials already exist');
        }

        $this->stopWhenFound = false;

        $this->asSuperAdmin = true;

        foreach ($this->adminUsers as $key => $auth) {
            $this->credentials[$key] = $this->getSuperAdminCredentials($key);
        }

        return $this;
    }

    /**
     * Is one record enough
     */
    protected function isNeedOneRecordOnly(): bool
    {
        return $this->stopWhenFound;
    }

    /**
     * Is allowed to pretend as super admin
     */
    public function isSuperAdminGranted(): bool
    {
        return $this->asSuperAdmin;
    }

    /**
     * Return super admin credentials
     */
    protected function getSuperAdminCredentials(string $domain): array
    {
        return [
            'username' => Config::server($domain)->auth('username'),
            'password' => Config::server($domain)->auth('password'),
        ];
    }
}

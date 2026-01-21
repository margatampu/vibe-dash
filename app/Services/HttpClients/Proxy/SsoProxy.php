<?php

namespace App\Services\HttpClients\Proxy;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Exceptions\ValidationException;
use App\Services\HttpClients\AdminUser;
use App\Services\Models\Token;

class SsoProxy
{
    use HasProxy;

    /**
     * Retrieve user info based on given token.
     *
     *
     * @return mixed|null
     *
     * @throws ConfigurationException|ValidationException
     */
    public function user(Token|array $token, ?string $email = null): mixed
    {
        $users = [];
        $useToken = $token;
        $username = [];
        foreach ($this->adminUsers as $domain => $sso) {
            if (! $sso instanceof AdminUser) {
                throw new ConfigurationException('unmatched authentication type');
            }

            if ($this->isSuperAdminGranted()) {
                if (! count($this->credentials)) {
                    throw new ConfigurationException('credentials not found');
                }

                if (! isset($token[$domain])) {
                    throw ValidationException::withMessages([
                        'token' => ['token not found'],
                    ]);
                }

                $useToken = $token[$domain];
                $username = $this->credentials[$domain];
            }

            if ($user = $sso->user($useToken, $username, $email)) {
                $users[$domain] = $user;

                // Only need data from one domain
                if ($this->isNeedOneRecordOnly()) {
                    $this->lastServerFound = $domain;

                    return $user;
                }
            }
        }

        // Only need data from one domain, but not found in all domain
        if ($this->isNeedOneRecordOnly()) {
            $this->resetLastServerFound();

            return null;
        }

        return $users;
    }

    /**
     * Retrieve user info based on given token.
     *
     *
     * @throws ConfigurationException|ValidationException
     */
    public function changePassword(array $token, array $data): array
    {
        $results = [];
        $useToken = $token;
        foreach ($this->adminUsers as $domain => $sso) {
            if (! $sso instanceof AdminUser) {
                throw new ConfigurationException('unmatched authentication type');
            }

            if ($this->isSuperAdminGranted()) {
                if (! isset($token[$domain])) {
                    throw ValidationException::withMessages([
                        'token' => ['token not found'],
                    ]);
                }

                $useToken = $token[$domain];
            }

            if ($sso->changePassword($useToken, $data)) {
                $results[$domain] = true;
            }
        }

        return $results;

    }
}

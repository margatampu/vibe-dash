<?php

namespace App\Services\HttpClients\Proxy;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Exceptions\ValidationException;
use App\Services\HttpClients\AdminUser;
use App\Services\Models\Token;

class AuthProxy
{
    use HasProxy;

    /**
     * Retrieve token from SSO services based on given credential.
     *
     * @throws ConfigurationException|ValidationException
     */
    public function token(): Token|array|null
    {
        $tokens = [];

        foreach ($this->adminUsers as $domain => $auth) {
            if (! $auth instanceof AdminUser) {
                throw new ConfigurationException('unmatched authentication type');
            }

            if (! count($this->credentials)) {
                throw new ConfigurationException('credentials not found');
            }

            if (array_key_exists($domain, $this->credentials)) {
                // There is domain in credentials, use super admin credentials
                $credential = $this->credentials[$domain];
            } else {
                // If there is no domain, it is consist of credentials only
                $credential = $this->credentials;
            }

            if ($token = $auth->token($credential)) {
                $tokens[$domain] = $token;

                // Only need data from one domain
                if ($this->isNeedOneRecordOnly()) {
                    $this->lastServerFound = $domain;

                    return $token;
                }
            }
        }

        // Only need data from one domain, but not found in all domain
        if ($this->isNeedOneRecordOnly()) {
            $this->resetLastServerFound();

            return null;
        }

        return $tokens;
    }

    /**
     * Verify given token from SSO services.
     *
     *
     * @throws ConfigurationException|ValidationException
     */
    public function verify(Token $token): array|bool
    {
        $verifies = [];
        foreach ($this->adminUsers as $domain => $auth) {
            if (! $auth instanceof AdminUser) {
                throw new ConfigurationException('unmatched authentication type');
            }

            if ($auth->verify($token)) {
                $verifies[$domain] = true;

                // Only need data from one domain
                if ($this->isNeedOneRecordOnly()) {
                    $this->lastServerFound = $domain;

                    return true;
                }
            }
        }

        // Only need data from one domain, but not found in all domain
        if ($this->isNeedOneRecordOnly()) {
            $this->resetLastServerFound();

            return false;
        }

        return $verifies;
    }

    /**
     * Use credentials given
     *
     * @return $this
     *
     * @throws ConfigurationException
     */
    public function useCredentials(array $credentials): static
    {
        if (count($this->credentials)) {
            throw new ConfigurationException('credentials already exist');
        }

        $this->credentials = $credentials;

        return $this;
    }
}

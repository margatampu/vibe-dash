<?php

namespace App\Services\Auth;

use Illuminate\Auth\CreatesUserProviders as IlluminateCreatesUserProviders;
use Illuminate\Contracts\Auth\UserProvider;
use InvalidArgumentException;

trait CreatesUserProviders
{
    use IlluminateCreatesUserProviders;

    /**
     * Create the user provider implementation for the driver.
     *
     * @param  string|null  $provider
     * @return void|UserProvider|null
     *
     * @throws InvalidArgumentException
     */
    public function createUserProvider($provider = null)
    {
        if (is_null($config = $this->getProviderConfiguration($provider))) {
            return;
        }

        if (isset($this->customProviderCreators[$driver = ($config['driver'] ?? null)])) {
            return call_user_func(
                $this->customProviderCreators[$driver],
                $this->app,
                $config
            );
        }

        return match ($driver) {
            'database' => $this->createDatabaseProvider($config),
            'eloquent' => $this->createEloquentProvider($config),
            'sso' => $this->createSsoProvider(),
            default => throw new InvalidArgumentException(
                "Authentication user provider [{$driver}] is not defined."
            ),
        };
    }

    /**
     * Create an instance of the Sso user provider.
     */
    protected function createSsoProvider(): SsoUserProvider
    {
        return new SsoUserProvider;
    }
}

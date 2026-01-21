<?php

namespace App\Services\Auth;

use Illuminate\Auth\AuthManager as LaravelAuthManager;
use Illuminate\Foundation\Application;

class AuthManager extends LaravelAuthManager
{
    use CreatesUserProviders;

    /**
     * Create a new Auth manager instance.
     *
     * @param  Application  $app
     * @return void
     */
    public function __construct($app)
    {
        parent::__construct($app);
    }

    /**
     * Create a token sso based authentication guard.
     */
    public function createSsoDriver(string $name, array $config): SsoGuard
    {
        // The token guard implements a basic API token based guard implementation
        // that takes an API token field from the request and matches it to the
        // user sso on sso server.
        $guard = new SsoGuard($name, $this->createUserProvider($config['provider'] ?? null), $this->app['session.store'], $this->app['request']);

        // When using the remember me functionality of the authentication services we
        // will need to be set the encryption instance of the guard, which allows
        // secure, encrypted cookie values to get generated for those cookies.
        if (method_exists($guard, 'setCookieJar')) {
            $guard->setCookieJar($this->app['cookie']);
        }

        if (method_exists($guard, 'setDispatcher')) {
            $guard->setDispatcher($this->app['events']);
        }

        if (method_exists($guard, 'setRequest')) {
            $guard->setRequest($this->app->refresh('request', $guard, 'setRequest'));
        }

        if (isset($config['remember'])) {
            $guard->setRememberDuration($config['remember']);
        }

        return $guard;
    }
}

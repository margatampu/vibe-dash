<?php

namespace App\Services\Auth;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Exceptions\ValidationException;
use App\Services\Facades\Config;
use App\Services\HttpClients\GuzzleHttpClient;
use App\Services\HttpClients\Proxy\AuthProxy;
use App\Services\HttpClients\Proxy\SsoProxy;
use App\Services\Models\Token;
use App\Services\Models\User;
use Exception;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SsoUserProvider implements UserProvider
{
    /**
     * The auth connection to jwt.
     */
    protected AuthProxy $auth;

    /**
     * The auth connection to sso.
     */
    protected SsoProxy $sso;

    /**
     * The user authenticated.
     */
    protected mixed $user;

    /**
     * The token of logged-in user
     */
    protected mixed $token;

    /**
     * Create a new sso user provider.
     *
     * @return void
     */
    public function __construct()
    {
        $httpAuthClients = [];
        $httpSsoClients = [];
        // Get all server domain available, and used it to set up http client for jwt and sso url used
        foreach (config('domain.use') as $domain) {
            $httpAuthClients[$domain] = new GuzzleHttpClient(['base_uri' => Config::server($domain)->url('jwt')]);
            $httpSsoClients[$domain] = new GuzzleHttpClient(['base_uri' => Config::server($domain)->url('sso')]);
        }

        $this->auth = new AuthProxy($httpAuthClients);

        $this->sso = new SsoProxy($httpSsoClients);
    }

    /**
     * Retrieve a user by their unique identifier.
     *
     * @param  mixed  $identifier
     *
     * @throws ConfigurationException
     * @throws ValidationException
     */
    public function retrieveById($identifier): Authenticatable|GenericUser|null
    {
        // Get user email as identifier
        $email = (new Token($identifier))->parse()->get('payload')->username;

        // User will cache for a week
        $user = Cache::remember('id_'.$email, 7 * 24 * 60 * 60, function () use ($identifier) {
            // Get user profile and acl info then parse it to user array
            return User::create($this->sso->user(new Token($identifier)));
        });

        // Logout if there is no user return from SSO
        if (! $user->isUserExist()) {
            return $this->getGenericUser(null);
        }

        // Authenticated failed for students try to access dashboard
        if ($user->isUserAllowedToLogIn()) {
            return $this->getGenericUser(null);
        }

        // Store active server on session, use user server if still not exist
        if (! session()->has('active-server')) {
            session(['active-server' => $user->getDestinationFirstServer()]);
        }

        return $this->getGenericUser($user);
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token.
     *
     * @param  mixed  $identifier
     * @param  string  $token
     */
    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        return null;
    }

    /**
     * Update the "remember me" token for the given user in storage.
     *
     * @param  string  $token
     */
    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token): void {}

    /**
     * Retrieve a user by the given credentials.
     *
     * @throws ConfigurationException|ValidationException
     */
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): Authenticatable|GenericUser|null
    {
        if (empty($credentials) || (count($credentials) === 1 && array_key_exists('password', $credentials))) {
            return null;
        }

        // Check user is existed on SSO auth
        if (count($credentials) === 1 && array_key_exists('X-DynEd-Tkn', $credentials)) {
            // Token stored in 'X-DynEd-Tkn' element
            $token = $credentials['X-DynEd-Tkn'];

            // Decrypt jwt payload
            try {
                $payload = json_decode(base64_decode(str_replace('_', '/', str_replace('-', '+', explode('.', $token)[1]))));
            } catch (Exception $e) {
                return null;
            }

            // Use expiration payload to check token valid time, and return user data
            if (time() < $payload->expiration) {
                return $this->getUserFromToken($credentials['X-DynEd-Tkn']);
            }

            return null;
        }

        // Check user is existed in SSO auth
        // Use for send resetting email
        // e.g: ['email' => 'email@email.com']
        if (count($credentials) === 1 && array_key_exists('email', $credentials)) {
            return $this->getUserExisted($credentials['email']);
        }

        // If password exist, check credentials to SSO auth
        // Use for login into app
        // e.g: ['username' => 'email@email.com', 'password' => 'credential']
        if (count($credentials) === 2 && array_key_exists('password', $credentials)) {
            return $this->getUserUsingCredentials($credentials);
        }

        // Check user is existed in SSO auth
        // Use for reset new password
        // e.g: ['email' => 'email@email.com', 'password' => 'credential', 'password_confirmation' => 'credential']
        if (count($credentials) === 3) {
            return $this->getUserExisted($credentials['email']);
        }

        return null;
    }

    /**
     * Get the generic user.
     */
    protected function getGenericUser(mixed $user): Authenticatable|GenericUser|null
    {
        if (! is_null($user)) {
            return new GenericUser((array) $user);
        }

        return null;
    }

    /**
     * Validate a user against the given credentials.
     *
     * @throws ConfigurationException|ValidationException
     */
    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        return $this->auth->verify($this->token);
    }

    /**
     * Rehash the user's password if required and supported.
     */
    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void {}

    /**
     * Retrieve a user by the given credentials.
     *
     * @throws ConfigurationException|ValidationException
     */
    protected function getUserUsingCredentials(array $credentials): Authenticatable|GenericUser|null
    {
        Log::notice('getUserUsingCredentials');
        $user = null;

        if ($this->token = $this->auth->useCredentials($credentials)->token()) {
            // Get user profile and acl info then parse it to user array
            $user = $this->sso->user($this->token);

            // Prevent login for empty user
            if (! $user) {
                return $this->getGenericUser(null);
            }

            // Added token as info
            $user->token = $this->token;
        }

        return $this->getGenericUser($user);
    }

    /**
     * Retrieve a user by the given credentials.
     *
     * @throws ConfigurationException|ValidationException
     */
    protected function getUserFromToken(string $token): Authenticatable|GenericUser|null
    {
        Log::notice('getUserFromToken');
        $token = new Token($token);

        // Get user profile and acl info then parse it to user array
        $user = $this->sso->user($token);

        // Prevent login for empty user
        if (! $user) {
            return $this->getGenericUser(null);
        }

        // Added token as info
        $user->token = $token;

        return $this->getGenericUser($user);
    }

    /**
     * Retrieve a user by the given credentials.
     *
     * @throws ConfigurationException|ValidationException
     */
    protected function getUserExisted(string $email): ?User
    {
        Log::notice('getUserExisted');
        $users = $this->sso->asSuperAdmin()->user($this->auth->asSuperAdmin()->token(), $email);

        // We need at least from one domain used
        $userEmail = '';
        foreach (config('domain.use') as $domain) {
            if (isset($users[$domain]) && $profile = optional($users[$domain])->profile) {
                $userEmail = $profile->email;
            }
        }

        // If user email not assigned, it means there is no such email
        if (! $userEmail) {
            return null;
        }

        $user = new User;
        $user->email = $userEmail;

        return $user;
    }

    /**
     * Change password using sso super admin credentials
     *
     * @throws ConfigurationException|ValidationException
     */
    public function changePassword(array $data): bool
    {
        $changePasswordResults = $this->sso->asSuperAdmin()->changePassword($this->auth->asSuperAdmin()->token(), $data);

        return (bool) count(array_filter($changePasswordResults)) == count($changePasswordResults);
    }

    //    /**
    //     * Get server where user registered
    //     *
    //     * @return string
    //     */
    //    public function getUserServerRegistered()
    //    {
    //        return $this->sso->getLastServerFound();
    //    }
}

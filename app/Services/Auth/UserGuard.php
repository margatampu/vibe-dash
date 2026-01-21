<?php

namespace App\Services\Auth;

// use App\Http\ApiResponse;
// use App\Services\Models\Sso\Acl\DashboardAccess;
// use App\Services\Models\Sso\Acl\DashboardOptions;
// use App\Services\Sso\Auth\stdClass;
use Illuminate\Support\Facades\Cache;

trait UserGuard
{
    //    use ApiResponse;
    //
    //    /**
    //     * Get the currently authenticated user profile.
    //     *
    //     * @return mixed
    //     */
    //    public function profile()
    //    {
    //        $user = $this->user();
    //
    //        // Return null if there is no profile element found
    //        if (!isset($user->profile)) {
    //            return;
    //        }
    //
    //        return $user->profile;
    //    }
    //
    //    /**
    //     * Get the currently authenticated user acl.
    //     *
    //     * @return mixed
    //     */
    //    public function acl($listName = null)
    //    {
    //        $user = $this->user();
    //
    //        // Return null if there is no list name
    //        if (is_null($listName)) {
    //            return;
    //        }
    //
    //        // Return null if there is no acl element found
    //        if (!isset($user->acl)) {
    //            return;
    //        }
    //
    //        // Return null if acl with given list name not found
    //        if (!isset($user->acl->{$listName})) {
    //            return;
    //        }
    //
    //        return $user->acl->{$listName};
    //    }
    //
    //    /**
    //     * Return dashboard data only
    //     *
    //     * @return mixed
    //     */
    //    public function dashboard()
    //    {
    //        return optional($this->acl('dashboard'));
    //    }
    //
    //    /**
    //     * Generate server configuration settings using define server
    //     *
    //     * @param  String  $server
    //     * @return stdClass
    //     */
    //    public function server($server = null)
    //    {
    //        // Use valid server only
    //        $server = $this->retrieveValidServer($server);
    //
    //        // Prepare return value object
    //        $return = new \stdClass;
    //
    //        $return->name = $server;
    //        $return->etest = config('urls.' . $server . '.etest');
    //        $return->etest_widget = config('urls.' . $server . '.etest_widget');
    //        $return->interim = config('urls.' . $server . '.interim');
    //        $return->interim_key = config('sso.' . $server . '.interim_key');
    //        $return->neoportal = config('urls.' . $server . '.neoportal');
    //        $return->vouchergen = config('urls.' . $server . '.voucher');
    //        $return->live = config('urls.' . $server . '.live');
    //        $return->sso = config('urls.' . $server . '.sso');
    //        $return->jwt = config('urls.' . $server . '.jwt');
    //        $return->jct = config('urls.' . $server . '.jct');
    //        $return->dsa = config('urls.' . $server . '.dsa');
    //        $return->reporting = config('urls.' . $server . '.reporting');
    //        $return->reportJwt = config('urls.' . $server . '.report.jwt');
    //        $return->reportDsa = config('urls.' . $server . '.report.dsa');
    //        $return->reportEtest = config('urls.' . $server . '.report.etest');
    //        $return->cert_api = config('urls.' . $server . '.certapi');
    //
    //        return $return;
    //    }
    //
    //    /**
    //     * Return super admin credentials
    //     *
    //     * @param  String  $server
    //     * @return array
    //     */
    //    public function getSuperAdminCredentials($server)
    //    {
    //        return [
    //            'username' => config('sso.' . $server . '.username'),
    //            'password' => config('sso.' . $server . '.password')
    //        ];
    //    }
    //
    //    /**
    //     * Change active server to given server
    //     *
    //     * @param  String  $server
    //     * @return array
    //     */
    //    public function changeActiveServer($server)
    //    {
    //        // Get urls using given server
    //        $serverUrls = $this->server($server);
    // TODO:: Is it necessary? Since data not stored
    //        // Retrieve super admin data using admin credentials
    //        $token = $this->provider->retrieveSuperAdmin($serverUrls->jwt, $this->getSuperAdminCredentials($serverUrls->name));
    //
    //        // Set super admin token to user
    //        $this->user->setSuperAdminToken($token);
    //
    //        // Change active server to the new one
    //        $this->user->setActiveServer($server);
    //    }
    //
    //    /**
    //     * Get super admin token. Token retrieve as object and send back as string
    //     *
    //     * @return String|null
    //     */
    //    public function getSuperAdminToken()
    //    {
    //        $serverUrls = $this->server();
    //
    //        $cacheKey = md5($serverUrls->neoportal . json_encode($this->getSuperAdminCredentials($serverUrls->name)));
    //
    //        return Cache::remember($cacheKey, 60, function () {
    //            $token = $this->user->getSuperAdminToken();
    //
    //            // If token null, retrieve for first time
    //            if (!$token) {
    //                // Get urls using user server value on acl dashboard
    //                $serverUrls = $this->server();
    //
    //                // Retrieve super admin data using admin credentials
    //                $token = $this->provider->retrieveSuperAdmin($serverUrls->jwt, $this->getSuperAdminCredentials($serverUrls->name));
    //            }
    //
    //            // Return null if token still not exist
    //            if (!$token) {
    //                return null;
    //            }
    //
    //            return $token->token;
    //        });
    //    }
    //
    //    /**
    //     * Return active server from user
    //     *
    //     * @return String
    //     */
    public function getActiveServer()
    {
        return $this->user->getActivatedServer();
    }
    //
    //    /**
    //     * Retrieve valid server after validating given server
    //     *
    //     * @param  String  $server
    //     * @return String
    //     */
    //    protected function retrieveValidServer($server = null)
    //    {
    //        // Get active server from session first
    //        if (!$server) {
    //            $server = $this->getActiveServer();
    //        }
    //
    //        // Get server optional from acl dashboard
    //        if (!$server) {
    //            $server = $this->dashboard()->server[0];
    //        }
    //
    //        // Force server to use lowercase only
    //        $server = strtolower($server);
    //
    //        // Use global as default if given params not exist
    //        if (!array_key_exists($server, config('urls'))) {
    //            $server = 'global';
    //        }
    //
    //        return $server;
    //    }
    //
    //    /**
    //     * Get current user uic
    //     *
    //     * @return string|null
    //     */
    //    public function getUserUIC()
    //    {
    //        return $this->dashboard()->uic[0];
    //    }
    //
    //    /**
    //     * Get current user server
    //     *
    //     * @return string|null
    //     */
    //    public function getUserServers()
    //    {
    //        return $this->dashboard()->server;
    //    }
    //
    //    /**
    //     * Get current user access
    //     *
    //     * @return string|null
    //     */
    //    public function getUserAccess()
    //    {
    //        return $this->dashboard()->access;
    //    }
    //
    //    /**
    //     * Check authorization of logged in user
    //     *
    //     * @param  string $method
    //     * @param  string $service
    //     *
    //     * @return void
    //     *
    //     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
    //     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
    //     */
    //    public function authorize($method, $service)
    //    {
    //        // Check property of logged in user dashboard
    //        if (!property_exists($this->dashboard()->access, $service)) {
    //            abort(400, 'Property ' . $service . ' is not exist');
    //        }
    //
    //        // Check access of user logged in of a system
    //        switch (strtolower($method)) {
    //            case 'read':
    //                if ($this->dashboard()->access->$service < DashboardAccess::ACCESS_READ) {
    //                    // return redirect()->back()->with('alert-danger', '<strong>Error</strong>: Sorry, you are not authorized to access the page');
    //                    abort(401);
    //                }
    //                break;
    //            case 'write':
    //                if ($this->dashboard()->access->$service < DashboardAccess::ACCESS_READ_WRITE) {
    //                    // return redirect()->back()->with('alert-danger', '<strong>Error</strong>: Sorry, you are not authorized to access the page');
    //                    abort(401);
    //                }
    //                break;
    //            default:
    //                // return redirect()->back()->with('alert-danger', '<strong>Error</strong>: Sorry, you are not authorized to access the page');
    //                abort(401);
    //        }
    //    }
    //
    //    /**
    //     * Check user access of logged in user
    //     *
    //     * @param  string $method
    //     * @param  string $service
    //     *
    //     * @return boolean
    //     *
    //     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
    //     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
    //     */
    //    public function can($method, $service)
    //    {
    //        // Check property of logged in user dashboard
    //        if (!property_exists($this->dashboard()->access, $service)) {
    //            return false;
    //        }
    //
    //        // Check access of user logged in of a system
    //        switch (strtolower($method)) {
    //            case 'read':
    //                if ($this->dashboard()->access->$service < DashboardAccess::ACCESS_READ) {
    //                    return false;
    //                }
    //                break;
    //            case 'write':
    //                if ($this->dashboard()->access->$service < DashboardAccess::ACCESS_READ_WRITE) {
    //                    return false;
    //                }
    //                break;
    //            default:
    //                return false;
    //        }
    //
    //        return true;
    //    }
    //
    //    /**
    //     * Check user option of logged in user
    //     *
    //     * @param  string $service
    //     *
    //     * @return boolean
    //     *
    //     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
    //     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
    //     */
    //    public function allowed($service)
    //    {
    //        // Check if options exist in user dashboard
    //        if (!optional($this->dashboard())->options) {
    //            return false;
    //        }
    //
    //        // Check property of logged in user dashboard
    //        if (!property_exists($this->dashboard()->options, $service)) {
    //            return false;
    //        }
    //
    //        // Check if value is off
    //        if ($this->dashboard()->options->$service == DashboardOptions::OPTIONS_OFF) {
    //            return false;
    //        }
    //
    //        return true;
    //    }
    //
    //    /**
    //     * Check if user allowed to edit other user
    //     *
    //     * @return bool
    //     */
    //    public function isAllowedToEdit($user)
    //    {
    //        // If level is dyned admin, allowed to edit all user
    //        if ($this->user->isLevelDynedAdmin()) {
    //            return true;
    //        }
    //
    //        // User cannot edit their own account
    //        if ($user->username != $this->user()->profile->email) {
    //            return true;
    //        }
    //
    //        return false;
    //    }
    //
    //    /**
    //     * When user has more than 1 server, user allowed to change
    //     * active server between them
    //     *
    //     * @return boolean
    //     */
    //    public function isAllowToChangeServer()
    //    {
    //        return optional($this->dashboard())->server ? count(optional($this->dashboard())->server) : 0;
    //    }
    //
    //    /**
    //     * Return displayed name, using fullname or email if not exist
    //     *
    //     * @return string
    //     */
    //    public function getDisplayedName()
    //    {
    //        if (!$profile = $this->profile()) {
    //            return '-';
    //        }
    //
    //        return isset($profile->fullname) ? $profile->fullname : $profile->email;
    //    }
    //
    //    /**
    //     * Return displayed avatar
    //     *
    //     * @return string
    //     */
    //    public function getDisplayedAvatar()
    //    {
    //        return $this->profile()->avatar;
    //    }
    //
    //    /**
    //     * Return displayed admin name
    //     *
    //     * @return string
    //     */
    //    public function getDisplayedAdmin()
    //    {
    //        // Get roles value
    //        if (!$role = optional($this->dashboard())->roles) {
    //            return '-';
    //        }
    //
    //        return $this->user->getDisplayedRoleName(isset($role[0]) ? $role[0] : null);
    //    }
    //
    //    /**
    //     * Get server where user registered
    //     *
    //     * @return string
    //     */
    //    public function getUserServerRegistered()
    //    {
    //        return $this->provider->getUserServerRegistered();
    //    }
    //
    //    /**
    //     * Return token in string format
    //     *
    //     * @return String
    //     */
    //    public function getToken()
    //    {
    //        return $this->token()->string();
    //    }
    //
    //    /**
    //     * Get the Token for the currently authenticated user.
    //     * In this case, token used as id
    //     *
    //     * @return mixed
    //     */
    //    public function token()
    //    {
    //        return $this->id();
    //    }
}

<?php

namespace App\Services\Helpers;

use Exception;
use Illuminate\Support\Facades\Auth;

class Config
{
    /**
     * Used server.
     */
    protected string $usedServer;

    /**
     * Set config url server
     */
    public function server(?string $server = null): static
    {
        $this->defineUsedServer($server);

        return $this;
    }

    /**
     * Define used server using authenticated server or default domain
     */
    protected function defineUsedServer(?string $server = null): void
    {
        // Use active server if no param given
        if (! $server) {
            if (! $this->getUsedServer()) {
                // Use active server as used server, or default domain if undefined yet
                $this->usedServer = Auth::getActiveServer() ?? config('domain.default');
            }
        } else {
            $this->usedServer = (array_search($server, config('domain.use')) !== null) ? $server : config('domain.default');
        }
    }

    /**
     * Get used server
     */
    protected function getUsedServer(): string
    {
        return $this->usedServer ?? config('domain.default');
    }

    /**
     * Get url from config
     *
     * @throws Exception
     */
    protected function getUrl(string $name): string
    {
        if (! $url = config('domain.'.$this->getUsedServer().'.'.$name)) {
            throw new Exception('url requested is not exist');
        }

        return $url;
    }

    /**
     * Get auth from config
     *
     * @throws Exception
     */
    protected function getAuth(string $name): string
    {
        if (! $url = config('domain.'.$this->getUsedServer().'.auth.'.$name)) {
            throw new Exception('url requested is not exist');
        }

        return $url;
    }

    /**
     * Use shorter function name for getUrl
     *
     * @throws Exception
     */
    public function url(string $name): string
    {
        return $this->getUrl($name);
    }

    /**
     * Use shorter function name for getAuth
     *
     * @throws Exception
     */
    public function auth(string $name): string
    {
        return $this->getAuth($name);
    }
}

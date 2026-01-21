<?php

namespace App\Services\HttpClients;

use App\Services\Exceptions\ConfigurationException;
use Illuminate\Support\Facades\Log;

abstract class AbstractApi
{
    /**
     * HTTP client.
     */
    protected HttpClientInterface $httpClient;

    /**
     * API endpoints.
     */
    protected array $endpoints;

    /**
     * API configuration.
     */
    protected array $config;

    /**
     * Raw response before modified
     */
    protected mixed $rawResponse;

    /**
     * AbstractApi constructor.
     */
    public function __construct(HttpClientInterface $httpClient, array $endpoints = [], array $config = [])
    {
        $this->httpClient = $httpClient;
        $this->endpoints = $endpoints;
        $this->config = $config;

        $this->configure();
    }

    /**
     * Setup HTTP client.
     */
    public function useHttpClient(HttpClientInterface $httpClient): void
    {
        $this->httpClient = $httpClient;
    }

    /**
     * Check whether HTTP client set.
     */
    protected function isHttpClientSet(): bool
    {
        return (bool) $this->httpClient;
    }

    /**
     * Check whether HTTP client set or throw an exception.
     *
     * @throws ConfigurationException
     */
    protected function httpClientSetOrFail(): static
    {
        if (! $this->isHttpClientSet()) {
            throw new ConfigurationException('missing http client');
        }

        return $this;
    }

    /**
     * Get endpoints.
     *
     * @param  null  $key
     *
     * @throws ConfigurationException
     */
    public function getEndpoints($key = null, string ...$args): mixed
    {
        // Return all endpoints exist
        if ($key === null) {
            return $this->endpoints;
        }

        // Return single endpoint with appended values
        if ($this->endpoints[$key]) {
            if (substr_count($this->endpoints[$key], '%s') == count($args)) {
                return sprintf($this->endpoints[$key], ...$args);
            }

            throw new ConfigurationException('arguments number is not match with required endpoint values');
        }

        return null;
    }

    /**
     * Set config.
     *
     * @param  null  $value
     */
    public function setEndpoints(array|string $key, $value = null): void
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->setEndpoints($k, $v);
            }

            return;
        }

        $this->endpoints[$key] = $value;
    }

    /**
     * Get config.
     *
     * @param  null  $key
     * @return array|mixed|null
     */
    public function getConfig($key = null): mixed
    {
        return $key === null
            ? $this->config
            : ($this->config[$key] ?? null);
    }

    /**
     * Set config.
     *
     * @param  null  $value
     */
    public function setConfig(array|string $key, $value = null): void
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->setConfig($k, $v);
            }

            return;
        }

        $this->config[$key] = $value;
    }

    /**
     * Configure default value.
     */
    protected function configure(): void
    {
        if (! $this->endpoints) {
            $this->endpoints = [];
        }

        if (! $this->endpoints) {
            $this->config = [
                'raw_response' => false, // By default, API return an object / encoded
            ];
        }
    }

    /**
     * Set raw response after hit url
     */
    protected function setRawResponse(mixed $rawResponse): void
    {
        $this->rawResponse = $rawResponse;

        Log::notice('Service Response', [$this->rawResponse]);
    }

    /**
     * Return raw response
     */
    protected function getRawResponse(): mixed
    {
        return $this->rawResponse;
    }
}

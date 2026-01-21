<?php

namespace App\Services\HttpClients;

interface HttpClientInterface
{
    /**
     * Get.
     */
    public function get(string $uri, array $options = []): mixed;

    /**
     * Post.
     */
    public function post(string $uri, array $options = []): mixed;

    /**
     * Put.
     */
    public function put(string $uri, array $options = []): mixed;

    /**
     * Patch.
     */
    public function patch(string $uri, array $options = []): mixed;

    /**
     * Delete.
     */
    public function delete(string $uri): mixed;
}

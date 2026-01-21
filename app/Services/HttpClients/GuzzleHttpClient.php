<?php

namespace App\Services\HttpClients;

use App\Services\Facades\Value;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

class GuzzleHttpClient implements HttpClientInterface
{
    /**
     * HTTP client.
     */
    private Client $client;

    /**
     * HTTP client config.
     */
    private array $config = [
        'timeout' => 5,
        'http_errors' => false,
        'verify' => false,
    ];

    /**
     * GuzzleHttpClient constructor.
     */
    public function __construct(array $config = [])
    {
        $this->client = new Client(
            array_merge($this->config, $config)
        );
    }

    /**
     * Get
     *
     * @throws GuzzleException
     */
    public function get(string $uri, array $options = []): ResponseInterface
    {
        return $this->client->get($uri, $this->appendDefaultOptions('get', $options));
    }

    /**
     * Post
     *
     * @throws GuzzleException
     */
    public function post(string $uri, array $options = []): ResponseInterface
    {
        return $this->client->post($uri, $this->appendDefaultOptions('post', $options));
    }

    /**
     * Put
     *
     * @throws GuzzleException
     */
    public function put(string $uri, array $options = []): ResponseInterface
    {
        return $this->client->put($uri, $this->appendDefaultOptions('put', $options));
    }

    /**
     * Patch
     *
     * @throws GuzzleException
     */
    public function patch(string $uri, array $options = []): ResponseInterface
    {
        return $this->client->patch($uri, $this->appendDefaultOptions('patch', $options));
    }

    /**
     * Delete
     *
     * @throws GuzzleException
     */
    public function delete(string $uri): ResponseInterface
    {
        return $this->client->delete($uri, $this->appendDefaultOptions('delete', []));
    }

    /**
     * Use defined options to given options
     *
     * @return array|\Closure[]
     */
    protected function appendDefaultOptions(string $method, array $options): array
    {
        // Get class name used
        $className = Value::default($options, 'class', 'unknown');

        // Convert options to collection for ease use
        $options = collect($options)->except('class');

        return array_merge($options->toArray(), ['on_stats' => function (\GuzzleHttp\TransferStats $stats) use ($method, $className, $options) {
            $status = collect($stats->getHandlerStats())->only([
                'url', 'http_code', 'total_time', 'header_size', 'request_size',
                'size_upload', 'speed_upload', 'upload_content_length',
                'size_download', 'speed_download', 'download_content_length',
                'local_ip', 'local_port',
            ]);

            $options = $options->toArray();

            if (config('app.env') != 'local' && isset($options['json']['password'])) {
                $options['json']['password'] = '********';
            }

            info($className, ['method' => strtoupper($method), 'options' => $options, 'handler status' => $status->toArray(), 'error data' => $stats->getHandlerErrorData()]);
        }]);
    }
}

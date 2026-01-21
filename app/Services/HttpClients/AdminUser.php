<?php

namespace App\Services\HttpClients;

use App\Services\Exceptions\ConfigurationException;
use App\Services\Exceptions\ValidationException;
use App\Services\Models\Token;
use App\Services\Status\Codes;
use Rakit\Validation\Validator;

class AdminUser extends AbstractApi
{
    /**
     * Configure default value.
     */
    protected function configure(): void
    {
        parent::configure();

        $this->endpoints = [
            'request' => 'token-request',
            'verify' => 'token-verify',
            'user' => 'user/%s',
            'user-by-admin' => 'user/%s/get/%s',
            'password' => 'user/%s/userpass',
        ];
    }

    /**
     * Retrieve token from SSO service based on given credential.
     *
     * @throws ConfigurationException
     * @throws ValidationException
     */
    public function token(array $credential): ?Token
    {
        $this->httpClientSetOrFail();

        $validation = (new Validator)->validate($credential, [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($validation->fails()) {
            throw ValidationException::withMessages([
                'username' => ['missing credential username or password'],
            ]);
        }

        $response = $this->httpClient->post(
            $this->getEndpoints('request'),
            [
                'class' => get_class($this),
                'json' => [
                    'username' => $credential['username'],
                    'password' => $credential['password'],
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
            ]
        );

        if ($response->getStatusCode() != Codes::OK) {
            return null;
        }

        $this->setRawResponse($response->getBody()->getContents());

        return new Token(
            json_decode($this->getRawResponse())->token
        );
    }

    /**
     * Verify given token from SSO service.
     *
     *
     * @throws ValidationException
     * @throws ConfigurationException
     */
    public function verify(Token $token): bool
    {
        $this->httpClientSetOrFail();

        $response = $this->httpClient->post(
            $this->getEndpoints('verify'),
            [
                'class' => get_class($this),
                'json' => [
                    'token' => $token->string(),
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
            ]
        );

        return (bool) $response->getStatusCode() == Codes::OK;
    }

    /**
     * Retrieve user info based on given token.
     *
     *
     * @throws ConfigurationException
     */
    public function user(Token $token, array $credentials, ?string $email = null): mixed
    {
        $this->httpClientSetOrFail();

        $endpoint = $this->getEndpoints('user', $token->parse()->get('payload')->username);
        if ($email) {
            $endpoint = $this->getEndpoints('user-by-admin', $credentials['username'], $email);
        }

        $response = $this->httpClient->get($endpoint,
            [
                'class' => get_class($this),
                'headers' => [
                    'X-DynEd-Tkn' => $token->string(),
                    'Accept' => 'application/json',
                ],
            ]
        );

        if ($response->getStatusCode() != Codes::OK) {
            return null;
        }

        $this->setRawResponse($response->getBody()->getContents());

        if ($this->getConfig('raw_response')) {
            return $this->getRawResponse();
        }

        return json_decode($this->getRawResponse());
    }

    /**
     * Retrieve user info based on given token.
     *
     *
     * @throws ConfigurationException
     */
    public function changePassword(Token $token, array $data): bool
    {
        $this->httpClientSetOrFail();

        $response = $this->httpClient->patch(
            $this->getEndpoints('password', $data['username']),
            [
                'class' => get_class($this),
                'headers' => [
                    'X-DynEd-Tkn' => $token->string(),
                    'Accept' => 'application/json',
                ],
                'json' => $data,
            ]
        );

        return $response->getStatusCode() != Codes::OK;
    }
}

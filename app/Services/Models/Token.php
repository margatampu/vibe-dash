<?php

namespace App\Services\Models;

use Illuminate\Support\Collection;

class Token
{
    /**
     * Token.
     */
    private string $token;

    /**
     * Token constructor.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get token in string.
     */
    public function string(): string
    {
        return $this->token;
    }

    /**
     * Parse return decoded token, which is JWT, into human-readable.
     */
    public function parse(): Collection
    {
        [$header, $payload, $signature] = explode('.', $this->token);

        return collect([
            'header' => json_decode(base64_decode($header)),
            'payload' => json_decode(base64_decode($payload)),
            'signature' => $signature,
        ]);
    }

    /**
     * Token to string.
     */
    public function __toString(): string
    {
        return $this->string();
    }
}

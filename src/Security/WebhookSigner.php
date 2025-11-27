<?php

namespace FSchmidDev\AuthBundle\Security;

class WebhookSigner
{
    public function __construct(
        private readonly string $secret
    )
    {
    }

    /**
     * Generates a HMAC-SHA256 signature for the given payload
     */
    public function sign(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->secret);
    }

    public function isValid(string $payload, string $signature): bool
    {
        $expected = $this->sign($payload);

        // hash_equals prevents timing attacks
        return hash_equals($signature, $expected);
    }
}
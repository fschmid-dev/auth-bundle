<?php

namespace FSchmidDev\AuthBundle\Enum;

final class Roles
{
    // Standard Symfony Roles
    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_ADMIN = 'ROLE_ADMIN';

    // Project Specific Roles
    // Using a prefix help to identify origin easily
    public const ROLE_COC_USER = 'ROLE_COC_USER';

    /**
     * Prevent instantiation
     */
    public function __construct()
    {
    }
}
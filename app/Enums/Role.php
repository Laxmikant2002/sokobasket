<?php

namespace App\Enums;

/**
 * Canonical role names used throughout the application.
 *
 * These values must match the `name` column in the `roles` table
 * so that Spatie\Permission can resolve them by name.
 */
interface Role
{
    public const ADMIN        = 'Admin';
    public const CUSTOMER     = 'Customer';
    public const MANAGER      = 'Manager';
    public const POS_OPERATOR = 'POS Operator';
    public const STUFF        = 'Stuff';
    public const VENDOR       = 'Vendor';
}


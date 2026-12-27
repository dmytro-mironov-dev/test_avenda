<?php

declare(strict_types=1);

namespace DocumentValidation\Tenant;

use RuntimeException;

final class UnknownTenantException extends RuntimeException
{
    public function __construct(string $tenantId)
    {
        parent::__construct(sprintf('No validation rules configured for tenant "%s".', $tenantId));
    }
}

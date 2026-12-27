<?php

declare(strict_types=1);

namespace DocumentValidation\Tenant;

use DocumentValidation\Rule\ValidationRule;

interface TenantRuleProvider
{
    /**
     * @return ValidationRule[]
     *
     * @throws UnknownTenantException
     */
    public function getRules(string $tenantId): array;
}

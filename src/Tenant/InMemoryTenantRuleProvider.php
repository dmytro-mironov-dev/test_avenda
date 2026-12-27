<?php

declare(strict_types=1);

namespace DocumentValidation\Tenant;

use DocumentValidation\Rule\ValidationRule;

final class InMemoryTenantRuleProvider implements TenantRuleProvider
{
    /**
     * @param array<string, ValidationRule[]> $rules rules indexed by tenant id
     */
    public function __construct(private readonly array $rules)
    {
    }

    public function getRules(string $tenantId): array
    {
        return $this->rules[$tenantId] ?? throw new UnknownTenantException($tenantId);
    }
}

<?php

declare(strict_types=1);

namespace DocumentValidation;

use DocumentValidation\Rule\CompositeRule;
use DocumentValidation\Tenant\TenantRuleProvider;

final class DocumentValidator
{
    public function __construct(private readonly TenantRuleProvider $ruleProvider)
    {
    }

    public function validate(Document $document): ValidationResult
    {
        $rules = new CompositeRule($this->ruleProvider->getRules($document->tenantId));

        return new ValidationResult($rules->validate($document));
    }
}

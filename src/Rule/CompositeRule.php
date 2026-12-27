<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;

/**
 * Lets a group of rules be used as a single one.
 */
final class CompositeRule implements ValidationRule
{
    /**
     * @param ValidationRule[] $rules
     */
    public function __construct(private readonly array $rules)
    {
    }

    public function validate(Document $document): array
    {
        $errors = [];
        foreach ($this->rules as $rule) {
            foreach ($rule->validate($document) as $error) {
                $errors[] = $error;
            }
        }
        return $errors;
    }
}

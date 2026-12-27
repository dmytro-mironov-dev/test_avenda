<?php

declare(strict_types=1);

namespace DocumentValidation;

final class ValidationResult
{
    public readonly bool $isValid;

    /**
     * @param string[] $errors
     */
    public function __construct(public readonly array $errors)
    {
        $this->isValid = $errors === [];
    }
}

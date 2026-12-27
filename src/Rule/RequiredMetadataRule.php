<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use InvalidArgumentException;

final class RequiredMetadataRule implements ValidationRule
{
    /**
     * @param string[] $fields
     */
    public function __construct(private readonly array $fields)
    {
        if ($fields === []) {
            throw new InvalidArgumentException('At least one metadata field is required.');
        }
    }

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->fields as $field) {
            if ($this->isMissing($document->metadata[$field] ?? null)) {
                $errors[] = sprintf('Metadata field "%s" is required.', $field);
            }
        }

        return $errors;
    }

    // not using empty() here, 0 and false are valid values
    private function isMissing(mixed $value): bool
    {
        if (is_string($value)) {
            return trim($value) === '';
        }

        return $value === null || $value === [];
    }
}

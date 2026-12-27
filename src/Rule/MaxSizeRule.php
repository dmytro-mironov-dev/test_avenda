<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use InvalidArgumentException;

final class MaxSizeRule implements ValidationRule
{
    public function __construct(private readonly int $maxBytes)
    {
        if ($maxBytes < 1) {
            throw new InvalidArgumentException('Max size must be greater than 0.');
        }
    }

    public function validate(Document $document): array
    {
        // strlen on purpose: the limit is in bytes, not characters
        $size = strlen($document->content);

        if ($size <= $this->maxBytes) {
            return [];
        }

        return [sprintf('Document size is %d bytes, maximum is %d.', $size, $this->maxBytes)];
    }
}

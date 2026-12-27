<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use InvalidArgumentException;

final class MinSizeRule implements ValidationRule
{
    public function __construct(private readonly int $minSize)
    {
        if ($minSize < 1) {
            throw new InvalidArgumentException('Min size must be greater than 0.');
        }
    }

    public function validate(Document $document): array
    {
        // strlen on purpose: the limit is in bytes, not characters
        $size = strlen($document->content);

        if ($size >= $this->minSize) {
            return [];
        }

        return [sprintf('Document size is %d bytes, minimum is %d.', $size, $this->minSize)];
    }
}

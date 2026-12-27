<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;

interface ValidationRule
{
    /**
     * @return string[] error messages, empty if the document passes
     */
    public function validate(Document $document): array;
}

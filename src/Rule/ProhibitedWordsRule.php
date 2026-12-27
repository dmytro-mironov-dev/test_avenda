<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use InvalidArgumentException;

final class ProhibitedWordsRule implements ValidationRule
{
    /**
     * @param string[] $words
     */
    public function __construct(private readonly array $words)
    {
        if ($words === []) {
            throw new InvalidArgumentException('At least one prohibited word is required.');
        }

        foreach ($words as $word) {
            if (trim($word) === '') {
                throw new InvalidArgumentException('Prohibited word cannot be empty.');
            }
        }
    }

    public function validate(Document $document): array
    {
        // preg_match fails on broken UTF-8, so the words could not be checked at all
        if (!mb_check_encoding($document->content, 'UTF-8')) {
            return ['Document content is not valid UTF-8.'];
        }

        $errors = [];

        foreach ($this->words as $word) {
            if ($this->containsWord($document->content, $word)) {
                $errors[] = sprintf('Document contains prohibited word "%s".', $word);
            }
        }

        return $errors;
    }

    private function containsWord(string $content, string $word): bool
    {
        // whole words only, "class" should not match "ass"
        $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{N}])/iu';

        return preg_match($pattern, $content) === 1;
    }
}

<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\CompositeRule;
use DocumentValidation\Rule\MaxSizeRule;
use DocumentValidation\Rule\ProhibitedWordsRule;
use DocumentValidation\Rule\RequiredMetadataRule;
use PHPUnit\Framework\TestCase;

final class CompositeRuleTest extends TestCase
{
    public function testCollectsErrorsFromNestedRules(): void
    {
        $rule = new CompositeRule([
            new CompositeRule([
                new MaxSizeRule(3),
                new RequiredMetadataRule(['author']),
            ]),
            new ProhibitedWordsRule(['spam']),
        ]);

        self::assertSame([
            'Document size is 4 bytes, maximum is 3.',
            'Metadata field "author" is required.',
            'Document contains prohibited word "spam".',
        ], $rule->validate(new Document('1', 'blog', 'spam')));
    }

    public function testPassesWithoutRules(): void
    {
        self::assertSame([], (new CompositeRule([]))->validate(new Document('1', 'blog', 'text')));
    }
}

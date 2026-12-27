<?php

declare(strict_types=1);

namespace DocumentValidation\Tests;

use DocumentValidation\Document;
use DocumentValidation\DocumentValidator;
use DocumentValidation\Rule\MaxSizeRule;
use DocumentValidation\Rule\ProhibitedWordsRule;
use DocumentValidation\Tenant\InMemoryTenantRuleProvider;
use DocumentValidation\Tenant\UnknownTenantException;
use PHPUnit\Framework\TestCase;

final class DocumentValidatorTest extends TestCase
{
    private DocumentValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            'bank' => [new MaxSizeRule(100)],
            'blog' => [new MaxSizeRule(5), new ProhibitedWordsRule(['casino'])],
            'free' => [],
        ]));
    }

    public function testSameContentIsValidatedByRulesOfItsTenant(): void
    {
        $bankResult = $this->validator->validate(new Document('1', 'bank', 'casino'));
        $blogResult = $this->validator->validate(new Document('2', 'blog', 'casino'));

        self::assertTrue($bankResult->isValid);
        self::assertSame([], $bankResult->errors);

        self::assertFalse($blogResult->isValid);
        self::assertSame([
            'Document size is 6 bytes, maximum is 5.',
            'Document contains prohibited word "casino".',
        ], $blogResult->errors);
    }

    public function testTenantWithoutRulesAcceptsAnyDocument(): void
    {
        self::assertTrue($this->validator->validate(new Document('1', 'free', 'casino'))->isValid);
    }

    public function testUnknownTenantIsNotSilentlyAccepted(): void
    {
        $this->expectException(UnknownTenantException::class);

        $this->validator->validate(new Document('1', 'shop', 'text'));
    }
}

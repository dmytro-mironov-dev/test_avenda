<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\MinSizeRule;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class MinSizeRuleTest extends TestCase
{
    public function testDocumentOfExactlyMinSizePasses(): void
    {
        $rule = new MinSizeRule(5);

        self::assertSame([], $rule->validate(new Document('1', 'bank', '12345')));
    }

    public function testTooSmallDocumentFails(): void
    {
        $rule = new MinSizeRule(5);

        self::assertSame(
            ['Document size is 4 bytes, minimum is 5.'],
            $rule->validate(new Document('1', 'bank', '1234'))
        );
    }

    public function testLimitMustBePositive(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Min size must be greater than 0.');

        new MinSizeRule(0);
    }
}

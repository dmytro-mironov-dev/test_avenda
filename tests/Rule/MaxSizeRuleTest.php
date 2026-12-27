<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\MaxSizeRule;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class MaxSizeRuleTest extends TestCase
{
    public function testDocumentOfExactlyMaxSizePasses(): void
    {
        $rule = new MaxSizeRule(5);

        self::assertSame([], $rule->validate(new Document('1', 'bank', '12345')));
    }

    public function testTooBigDocumentFails(): void
    {
        $rule = new MaxSizeRule(5);

        self::assertSame(
            ['Document size is 6 bytes, maximum is 5.'],
            $rule->validate(new Document('1', 'bank', '123456'))
        );
    }

    public function testSizeIsCountedInBytes(): void
    {
        $rule = new MaxSizeRule(3);

        // 2 characters, 4 bytes
        self::assertCount(1, $rule->validate(new Document('1', 'bank', 'éé')));
    }

    public function testLimitMustBePositive(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MaxSizeRule(0);
    }
}

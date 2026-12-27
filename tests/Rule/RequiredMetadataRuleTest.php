<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\RequiredMetadataRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequiredMetadataRuleTest extends TestCase
{
    public function testReportsEveryMissingField(): void
    {
        $rule = new RequiredMetadataRule(['author', 'title', 'year']);
        $document = new Document('1', 'bank', 'text', ['title' => 'Report']);

        self::assertSame([
            'Metadata field "author" is required.',
            'Metadata field "year" is required.',
        ], $rule->validate($document));
    }

    #[DataProvider('emptyValues')]
    public function testEmptyValueIsTreatedAsMissing(mixed $value): void
    {
        $rule = new RequiredMetadataRule(['author']);

        self::assertCount(1, $rule->validate(new Document('1', 'bank', 'text', ['author' => $value])));
    }

    public static function emptyValues(): array
    {
        return [
            'null' => [null],
            'empty string' => [''],
            'spaces' => ['  '],
            'empty array' => [[]],
        ];
    }

    #[DataProvider('filledValues')]
    public function testFilledValuePasses(mixed $value): void
    {
        $rule = new RequiredMetadataRule(['field']);

        self::assertSame([], $rule->validate(new Document('1', 'bank', 'text', ['field' => $value])));
    }

    public static function filledValues(): array
    {
        return [
            'string' => ['John'],
            'zero' => [0],
            'false' => [false],
        ];
    }

    public function testFieldListCannotBeEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new RequiredMetadataRule([]);
    }
}

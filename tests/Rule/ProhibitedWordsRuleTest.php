<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\ProhibitedWordsRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProhibitedWordsRuleTest extends TestCase
{
    #[DataProvider('contents')]
    public function testFindsWord(string $word, string $content, bool $found): void
    {
        $errors = (new ProhibitedWordsRule([$word]))->validate(new Document('1', 'blog', $content));

        self::assertCount($found ? 1 : 0, $errors);
    }

    public static function contents(): array
    {
        return [
            'same case' => ['spam', 'this is spam', true],
            'other case' => ['spam', 'this is SPAM!', true],
            'part of another word' => ['ass', 'first class', false],
            'cyrillic' => ['казино', 'Лучшее КАЗИНО города', true],
            'regex characters' => ['c++', 'I like C++ a lot', true],
            'clean text' => ['spam', 'hello', false],
            'empty content' => ['spam', '', false],
        ];
    }

    public function testReportsEachFoundWord(): void
    {
        $rule = new ProhibitedWordsRule(['spam', 'casino', 'lottery']);

        self::assertSame([
            'Document contains prohibited word "spam".',
            'Document contains prohibited word "casino".',
        ], $rule->validate(new Document('1', 'blog', 'casino and spam')));
    }

    public function testBrokenEncodingDoesNotPass(): void
    {
        $rule = new ProhibitedWordsRule(['spam']);

        self::assertSame(
            ['Document content is not valid UTF-8.'],
            $rule->validate(new Document('1', 'blog', "spam \xFF"))
        );
    }

    #[DataProvider('invalidWordLists')]
    public function testInvalidWordList(array $words): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ProhibitedWordsRule($words);
    }

    public static function invalidWordLists(): array
    {
        return [
            'no words' => [[]],
            'blank word' => [['spam', ' ']],
        ];
    }
}

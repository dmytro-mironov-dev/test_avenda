<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use DocumentValidation\Document;
use DocumentValidation\DocumentValidator;
use DocumentValidation\Rule\CompositeRule;
use DocumentValidation\Rule\MaxSizeRule;
use DocumentValidation\Rule\ProhibitedWordsRule;
use DocumentValidation\Rule\RequiredMetadataRule;
use DocumentValidation\Rule\ValidationRule;
use DocumentValidation\Tenant\InMemoryTenantRuleProvider;
use DocumentValidation\Tenant\UnknownTenantException;

// custom rule, nothing in src/ has to change for it
$allowedLanguages = new class (['en', 'nl']) implements ValidationRule {
    public function __construct(private readonly array $languages)
    {
    }

    public function validate(Document $document): array
    {
        $language = $document->metadata['language'] ?? null;

        return in_array($language, $this->languages, true) ? [] : ['Document language is not allowed.'];
    }
};

// rules shared by several tenants
$commonRules = new CompositeRule([
    new MaxSizeRule(200),
    new RequiredMetadataRule(['author']),
]);

$ruleProvider = new InMemoryTenantRuleProvider([
    'bank' => [
        $commonRules,
        new RequiredMetadataRule(['contractNumber']),
        $allowedLanguages,
    ],
    'blog' => [
        $commonRules,
        new ProhibitedWordsRule(['casino', 'spam']),
    ],
]);

$validator = new DocumentValidator($ruleProvider);

$documents = [
    new Document('doc-1', 'bank', 'Loan agreement', [
        'author' => 'John',
        'contractNumber' => 'C-42',
        'language' => 'en',
    ]),
    new Document('doc-2', 'bank', 'Loan agreement', ['author' => 'John']),
    new Document('doc-3', 'blog', 'My first post', ['author' => 'Kate']),
    new Document('doc-4', 'blog', 'Best CASINO in town!' . str_repeat('!', 200)),
    new Document('doc-5', 'shop', 'Price list'),
];

foreach ($documents as $document) {
    echo "{$document->id} (tenant: {$document->tenantId})\n";

    try {
        // only to show which rules apply, the validator does this lookup itself
        foreach ($ruleProvider->getRules($document->tenantId) as $rule) {
            echo '  rule: ' . ($rule === $allowedLanguages ? 'allowed languages (custom)' : $rule::class) . "\n";
        }

        $result = $validator->validate($document);
    } catch (UnknownTenantException $e) {
        echo "  ERROR: {$e->getMessage()}\n\n";
        continue;
    }

    echo $result->isValid ? "  VALID\n" : "  INVALID\n";

    foreach ($result->errors as $error) {
        echo "   - {$error}\n";
    }

    echo "\n";
}

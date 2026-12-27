<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Tenant;

use DocumentValidation\Rule\MaxSizeRule;
use DocumentValidation\Tenant\InMemoryTenantRuleProvider;
use DocumentValidation\Tenant\UnknownTenantException;
use PHPUnit\Framework\TestCase;

final class InMemoryTenantRuleProviderTest extends TestCase
{
    public function testReturnsRulesOfGivenTenant(): void
    {
        $bankRule = new MaxSizeRule(10);
        $provider = new InMemoryTenantRuleProvider([
            'bank' => [$bankRule],
            'blog' => [new MaxSizeRule(20)],
        ]);

        self::assertSame([$bankRule], $provider->getRules('bank'));
    }

    public function testUnknownTenant(): void
    {
        $this->expectException(UnknownTenantException::class);
        $this->expectExceptionMessage('No validation rules configured for tenant "shop".');

        (new InMemoryTenantRuleProvider([]))->getRules('shop');
    }
}

# Document validation

PHP 8.1+

```
composer install
composer test
composer demo
```

## Design

A `Document` has an id, tenant id, content and metadata. Each company (tenant) has its own identifier and its own set of rules, so the validator takes the `tenantId` from the document, gets the rules of that company from `TenantRuleProvider` and runs the document through them.

The main idea is a composite. Every check is a small class that implements the `ValidationRule` interface. `CompositeRule` implements the same interface, but inside it has an array of other rules, as many as needed. Rules are passed through the constructor, so they are easy to add with dependency injection: a service provider in Laravel, `di.xml` in Magento. To add a new check I only need to write a new class and add it to the company's rules, the validator doesn't change.

All rules are always executed, so the result contains all the errors and not just the first one. If a tenant is unknown, I throw an exception, because otherwise a typo in the id would silently turn the validation off.

# Customization

- [Enums without the trait](#enums-without-the-trait)
- [Replacing the translator](#replacing-the-translator)

## Enums without the trait

The trait calls the translator bound to the contract `JosefTraxler\LaravelEnumTranslator\Contracts\Translator`.
The facade `JosefTraxler\LaravelEnumTranslator\Facades\Translator` gives the label of any enum, also one without
the trait, e.g. an enum of another package:

```php
use JosefTraxler\LaravelEnumTranslator\Facades\Translator;

Translator::trans(Status::Pending); // "Pending"
Translator::trans(Status::Pending, 'de'); // "Ausstehend"
```

The label comes from the same [sources](getting-started.md#sources-of-a-label) as `trans()` of the trait.

## Replacing the translator

The package binds the contract to `JosefTraxler\LaravelEnumTranslator\Translator` as a singleton. Bind your own
implementation in the `register()` method of your `AppServiceProvider`, e.g. a subclass with other fallback labels:

```php
use App\Translation\EnumTranslator;
use Illuminate\Support\ServiceProvider;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as EnumTranslatorContract;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EnumTranslatorContract::class, EnumTranslator::class);
    }
}
```

```php
namespace App\Translation;

use JosefTraxler\LaravelEnumTranslator\Translator;

class EnumTranslator extends Translator
{
    public function humanReadableValue(\UnitEnum $enum): string
    {
        return $enum->name;
    }
}
```

A test may replace the translator with the `swap()` method of the facade, e.g. `Translator::swap($fakeTranslator)`.

---

[Documentation](README.md) · Next: [API reference](api-reference.md)

# Customization

- [Replacing the translator](#replacing-the-translator)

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

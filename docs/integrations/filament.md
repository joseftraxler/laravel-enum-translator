# Filament

- [TranslatableEnumWithLabel](#translatableenumwithlabel)
- [Supported versions](#supported-versions)

## TranslatableEnumWithLabel

Filament labels enums, e.g. the options of a select, table columns and filters, via the `getLabel()` method
of its [`HasLabel`](https://filamentphp.com/docs/5.x/advanced/enums#enum-labels) interface. The trait
`JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel` extends `TranslatableEnum`
with `getLabel()`, which returns `trans()` in the current locale. An enum implementing `HasLabel` with this trait
is given to Filament as it is:

```php
use Filament\Forms\Components\Select;
use Filament\Support\Contracts\HasLabel;
use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel;

enum Priority: string implements HasLabel
{
    use TranslatableEnumWithLabel;

    #[Label('Low')]
    case Low = 'low';

    #[Label('Normal')]
    case Normal = 'normal';

    #[Label('Urgent')]
    case High = 'high';
}

Select::make('priority')
    ->options(Priority::class)
    ->required();
```

The labels come from the same [sources](../getting-started.md#sources-of-a-label) as `trans()`, so an enum
with [translations](../translations.md) is labelled in the locale of the panel. "WithLabel" in the name of the trait
refers to `getLabel()` of the `HasLabel` interface, not to the `#[Label]` attribute: the attribute works without this
trait, and `getLabel()` works without the attribute.

## Supported versions

Filament is not a dependency of the package. Install it in your application: `filament/filament` 3.3+, 4 or 5.
Composer installs a release that supports your Laravel version; Laravel 13 is supported by Filament 3.3.54+, 4.9+
and 5.4+.

---

[Documentation](../README.md) · Next: [Customization](../customization.md)

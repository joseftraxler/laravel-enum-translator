<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="logos/logo-dark.svg">
  <img src="logos/logo-light.svg" alt="Laravel Enum Translator" width="570">
</picture>

## _'Cause every case has something to say._

Labels for native PHP enums in Laravel – from language files, a fixed attribute or the enum itself.

[![CI](https://img.shields.io/github/actions/workflow/status/joseftraxler/laravel-enum-translator/CI.yml?branch=main&style=flat-square&label=CI)](https://github.com/joseftraxler/laravel-enum-translator/actions/workflows/CI.yml)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/joseftraxler/laravel-enum-translator?style=flat-square)](https://packagist.org/packages/joseftraxler/laravel-enum-translator)
[![Total Downloads](https://img.shields.io/packagist/dt/joseftraxler/laravel-enum-translator?style=flat-square)](https://packagist.org/packages/joseftraxler/laravel-enum-translator)
[![PHP Version](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/supported-versions.php)
[![Laravel Version](https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/docs/releases)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%20max-2A5EA7?style=flat-square)](https://github.com/joseftraxler/laravel-enum-translator/blob/main/phpstan.neon)
[![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)](LICENSE)

[Installation](#installation) · [Why](#why) · [Usage](#usage) · [Features](#features) · [Documentation](docs/README.md)

</div>

## Installation

```bash
composer require joseftraxler/laravel-enum-translator
```

Requires PHP 8.4+ and Laravel 12 or 13. The service provider is registered automatically through package discovery;
there is no configuration to publish.

## Why

A label of an enum usually means a method with a `match` over all cases in every enum, repeated for each enum
that is shown to users. With the trait `TranslatableEnum`, an enum gets its labels from language files, from
a fixed attribute or from its own values, without any method of its own:

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Status: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}

Status::InProgress->trans(); // "In progress"
Status::selectOptions(); // ['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed']
```

The trait is only a shortcut. The translator gives the label of any enum, also one without the trait, e.g. an enum
of another package:

```php
use JosefTraxler\LaravelEnumTranslator\Facades\Translator;

Translator::trans(Status::InProgress); // "In progress"
Translator::trans(Status::InProgress, 'de'); // "In Bearbeitung" with the German translations below
```

See [getting started](docs/getting-started.md#any-enum) for more.

## Usage

### Translations

Translate an enum in multiple languages in `lang/{locale}/enums.php`, keyed by the enum class and its values:

```php
// lang/en/enums.php
use App\Enums\Status;

return [
    Status::class => [
        Status::Pending->value => 'Pending',
        Status::InProgress->value => 'In progress',
        Status::Completed->value => 'Completed',
    ],
];
```

```php
// lang/de/enums.php
use App\Enums\Status;

return [
    Status::class => [
        Status::Pending->value => 'Ausstehend',
        Status::InProgress->value => 'In Bearbeitung',
    ],
];
```

The label is taken from the requested (or current) locale, then from the fallback locale:

```php
Status::InProgress->trans(); // "In progress" in the locale en
Status::InProgress->trans(locale: 'de'); // "In Bearbeitung"
Status::Completed->trans(locale: 'de'); // "Completed" from the fallback locale en
```

See [translations](docs/translations.md) for the keys, a custom namespace and missing translations.

### Fixed labels

An enum in a single language can define its labels with the `#[Label]` attribute:

```php
use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Priority: string
{
    use TranslatableEnum;

    #[Label('Low')]
    case Low = 'low';

    #[Label('Normal')]
    case Normal = 'normal';

    #[Label('Urgent')]
    case High = 'high';
}

Priority::High->trans(); // "Urgent"
Priority::High->trans(locale: 'de'); // "Urgent"
```

### Where a label comes from

A label is taken from the first source that has it:

1. the attribute `#[Label]` of the case,
2. the Laravel translator – the requested (or current) locale, then the fallback locale,
3. the [fallback label](docs/fallback-labels.md) made from the value of a string-backed enum or the name of the case.

The attribute is a fixed label for enums in a single language: it takes precedence over language files and ignores
the locale, and a case with it does not ask the translator, so it costs no lookups and is never reported as a missing
translation. An enum in multiple languages uses language files instead, with its default text in the file
of the fallback locale. See [getting started](docs/getting-started.md#sources-of-a-label) for more.

### Blade

An enum implementing `Htmlable` is printed as its label in the current locale, escaped:

```php
use Illuminate\Contracts\Support\Htmlable;

enum Status: string implements Htmlable
{
    use TranslatableEnum;

    // …
}
```

```blade
<span class="badge badge-{{ $order->status->value }}">{{ $order->status }}</span>
```

> Without `implements Htmlable`, Blade prints the raw value of a backed enum (`in_progress`) and fails on a pure enum.
> Use `{{ $order->status->trans() }}` there.

See [displaying labels](docs/displaying-labels.md) for forms, API responses and notifications.

### Filament

Filament labels enums via the `getLabel()` method of its `HasLabel` interface. Use the trait
`TranslatableEnumWithLabel` instead of `TranslatableEnum`, and the enum is given to Filament as it is:

```php
use Filament\Forms\Components\Select;
use Filament\Support\Contracts\HasLabel;
use JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel;

enum Priority: string implements HasLabel
{
    use TranslatableEnumWithLabel;

    // …
}

Select::make('priority')
    ->options(Priority::class)
    ->required();
```

See [Filament](docs/integrations/filament.md) for the supported versions.

## Features

- **[Translations](docs/translations.md)** – labels from Laravel language files in the requested, current or fallback
  locale, keyed by the enum class and its values, with a custom namespace, Laravel's missing key handler
  and complete translations of every case checked by PHPStan
- **[Fixed labels](docs/fixed-labels.md)** – labels of enums in a single language with the `#[Label]` attribute
- **[Fallback labels](docs/fallback-labels.md)** – a readable label made from the value or the name of the case,
  keeping acronyms such as `XML` or `IDs`
- **[Displaying labels](docs/displaying-labels.md)** – Blade, select options, API responses and notifications
- **Integrations** – labels of enums in [Filament](docs/integrations/filament.md)
- **[Any enum](docs/getting-started.md#any-enum)** – labels of enums without the trait through the facade `Translator`
- **[Customization](docs/customization.md)** – a replaceable implementation of the translator
- **[API reference](docs/api-reference.md)** – methods of the traits, the facade and the attributes

## Documentation

- [Documentation](docs/README.md) – translations, fixed and fallback labels, Blade, Filament and customization
- [Contributing](CONTRIBUTING.md) – testing and code quality
- [Issues](https://github.com/joseftraxler/laravel-enum-translator/issues) – bug reports and feature requests

## License

MIT License © [Josef Traxler](https://github.com/joseftraxler), see the [LICENSE](LICENSE) file for details.

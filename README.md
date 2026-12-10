# Laravel Enum Translator

[![Latest Version on Packagist](https://img.shields.io/packagist/v/joseftraxler/laravel-enum-translator.svg?style=flat-square)](https://packagist.org/packages/joseftraxler/laravel-enum-translator)
[![Total Downloads](https://img.shields.io/packagist/dt/joseftraxler/laravel-enum-translator.svg?style=flat-square)](https://packagist.org/packages/joseftraxler/laravel-enum-translator)
![PHP Version](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php)
![Laravel Version](https://img.shields.io/badge/Laravel-12%2B-FF2D20?style=flat-square&logo=laravel)
![License](https://img.shields.io/badge/license-MIT-green.svg?style=flat-square)
[![CI](https://github.com/joseftraxler/laravel-enum-translator/actions/workflows/CI.yml/badge.svg)](https://github.com/joseftraxler/laravel-enum-translator/actions/workflows/CI.yml)

A lightweight, zero-configuration Laravel package that provides simple and elegant translation for native PHP enums using **attributes**, **Laravel's translator**, or automatic **human-readable fallback**.

This package eliminates the need for boilerplate code when working with enums that need translations. Just add the trait and start translating!

---

## Table of Contents

- [Quick Start](#quick-start)
- [Installation](#installation)
- [Usage](#usage)
- [Translation Sources (Priority Order)](#translation-sources-priority-order)
- [Advanced Usage](#advanced-usage)
- [Real-World Examples](#real-world-examples)
- [Filament Integration](#filament-integration)
- [Testing](#testing)
- [How It Works](#how-it-works)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Quick Start

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum Status: string
{
    use TranslatableEnum;

    #[Trans('In Progress')]
    case InProgress = 'in_progress';
    
    #[Trans('Completed')]
    case Completed = 'completed';
}

// Use it anywhere
echo Status::InProgress->trans(); // "In Progress"
```

---

## Installation

```bash
composer require joseftraxler/laravel-enum-translator
```

### Requirements

- **PHP** 8.4+
- **Laravel** 12+

### Zero Configuration

The package is **auto-discovered** by Laravel and requires **no configuration files or service providers**. It works out of the box!

---

## Usage

### Step 1: Add the Trait to Your Enum

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum MyEnum: string
{
    use TranslatableEnum;

    case MyValue = 'my_value';
}
```

### Step 2: Translate Enum Values

```php
// Using the trait method
echo MyEnum::MyValue->trans();

// In Blade templates (if enum implements Htmlable)
{{ MyEnum::MyValue }}

// Get all enum options for forms
$options = MyEnum::selectOptions(); // ['my_value' => 'My value']
```

---

## Translation Sources (Priority Order)

The package attempts to resolve translations in this order:

1. **Attribute Translation** (`#[Trans('…')]`) — Highest priority
2. **Laravel Translator** (language files)
3. **Human-Readable Fallback** — Always available

---

## Advanced Usage

### 1) Attribute Translation (Highest Priority)

Use the `#[Trans()]` attribute to define hardcoded translations:

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum Priority: string
{
    use TranslatableEnum;

    #[Trans('Urgent')]
    case High = 'high';
    
    #[Trans('Normal')]
    case Medium = 'medium';
    
    #[Trans('Low Priority')]
    case Low = 'low';
}

echo Priority::High->trans(); // "Urgent"
```

**When to use:** Great for static translations that never change or when you want consistency without touching language files.

---

### 2) Laravel Translator (Flexible & Multi-Language)

Use Laravel's standard language files for translations:

#### Create Language Files

**`resources/lang/en/enums.php`**

```php
<?php

return [
    \App\Enums\Status::class => [
        'pending' => 'Pending Review',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ],
    \App\Enums\Priority::class => [
        'high' => 'High Priority',
        'medium' => 'Medium Priority',
        'low' => 'Low Priority',
    ],
];
```

**`resources/lang/de/enums.php`**

```php
<?php

return [
    \App\Enums\Status::class => [
        'pending' => 'Überprüfung ausstehend',
        'approved' => 'Genehmigt',
        'rejected' => 'Abgelehnt',
    ],
];
```

#### Usage

```php
enum Status: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}

// English (default)
echo Status::Pending->trans(); // "Pending Review"

// German
echo Status::Pending->trans(locale: 'de'); // "Überprüfung ausstehend"

// Falls back to human-readable if translation not found
echo Status::SomeOther->trans(); // "Some Other"
```

#### Custom Translation Namespaces

By default, the package looks for translations in `enums.{EnumClass}.{value or name}`. You can customize this:

```php
use JosefTraxler\LaravelEnumTranslator\Attributes\TranslatorNamespace;

#[TranslatorNamespace('app.statuses')]
enum Status: string
{
    use TranslatableEnum;

    case Pending = 'pending';
}

// Looks for translation in: app.statuses.pending
```

#### Translation Lookup

The translation is looked up as a key of the namespace array (`enums.{EnumClass}` by default), first in the current locale, then in the fallback locale. Values containing a dot, such as `users.view`, work the same way:

```php
// resources/lang/en/enums.php
return [
    \App\Enums\Permission::class => [
        'users.view' => 'Can view users',
    ],
];
```

Nested formats (`'users' => ['view' => …]`) and JSON translations (`lang/en.json`) with the full key `enums.{EnumClass}.{value}` are not used. A missing translation is reported to Laravel's missing key handler (`Lang::handleMissingKeysUsing()`) once, by its full key, unless that key exists in one of these unused formats.

**When to use:** When you need multi-language support or dynamic translations that can be managed through language files.

---

### 3) Human-Readable Fallback (Always Available)

If no attribute or translation exists, the package automatically converts the value of a string-backed enum, or the case name of a pure or int-backed enum (translations are still looked up by the value):

```php
enum Status: string
{
    use TranslatableEnum;

    case InProgress = 'in_progress';
    case MyValue = 'MyValue';
    case STATUS_OPEN = 'STATUS_OPEN';
}

echo Status::InProgress->trans();   // "In progress"
echo Status::MyValue->trans();      // "My Value"
echo Status::STATUS_OPEN->trans();  // "STATUS OPEN" (keeps acronyms)

enum Level: int
{
    use TranslatableEnum;

    case InProgress = 1;
}

echo Level::InProgress->trans();    // "In Progress" (from the case name, not "1")
```

**Conversion rules:**
- Underscores and dashes → spaces (consecutive ones become a single space)
- camelCase → words with spaces, keeping their case (`camelCaseValue` → "Camel Case Value")
- Acronyms are split from the following word (`XMLParser` → "XML Parser", `getHTTPResponse` → "Get HTTP Response"), keeping a plural `s` (`UserIDs` → "User IDs")
- UPPERCASE words → kept uppercase (for acronyms)
- First letter → uppercase

**When to use:** Perfect for development or quick prototypes where translations aren't critical.

---

## Real-World Examples

### Example 1: User Roles

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum UserRole: string
{
    use TranslatableEnum;

    #[Trans('Administrator')]
    case Admin = 'admin';
    
    #[Trans('Editor')]
    case Editor = 'editor';
    
    #[Trans('Viewer')]
    case Viewer = 'viewer';
}

// In a form
<select name="role">
    @foreach(UserRole::selectOptions() as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>
```

### Example 2: Order Status with Multi-Language Support

**Enum definition:**

```php
enum OrderStatus: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
}
```

**Language files:**

**`resources/lang/en/enums.php`**
```php
return [
    OrderStatus::class => [
        'pending' => 'Awaiting Payment',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Order Cancelled',
    ],
];
```

**`resources/lang/es/enums.php`**
```php
return [
    OrderStatus::class => [
        'pending' => 'Esperando Pago',
        'processing' => 'En Procesamiento',
        'shipped' => 'Enviado',
        'delivered' => 'Entregado',
        'cancelled' => 'Pedido Cancelado',
    ],
];
```

**Usage:**

```php
// In notification emails
$order->status->trans(locale: 'es'); // Spanish translation

// In API responses
return [
    'status' => $order->status->trans(),
    'label' => $order->status->trans(locale: 'de'),
];
```

### Example 3: Filament Select Field

```php
use Filament\Forms\Components\Select;

Select::make('priority')
    ->options(Priority::selectOptions())
    ->required(),
```

With the [Filament integration](#filament-integration) (the enum implements `HasLabel` and uses `TranslatableEnumWithLabel`),
the enum is given to the select as it is:

```php
Select::make('priority')
    ->options(Priority::class)
    ->required(),
```

### Example 4: Blade Template with Htmlable Interface

```php
use Illuminate\Contracts\Support\Htmlable;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum BadgeStatus: string implements Htmlable
{
    use TranslatableEnum;

    case Success = 'success';
    case Warning = 'warning';
    case Error = 'error';
}

<!-- In Blade -->
<span class="badge badge-{{ $status->value }}">
    {{ $status }}
</span>

<!-- Renders as: -->
<!-- <span class="badge badge-success">Success</span> -->
```

---

## Select Options Helper

Convert all enum cases to an associative array perfect for HTML `<select>` elements, Laravel form components, Filament, Nova, etc.

```php
MyEnum::selectOptions();

// Returns:
[
    'my_value' => 'My value',
    'other_value' => 'Other value',
]
```

Works with both **backed enums** (uses `value`) and **pure enums** (uses `name`):

```php
// Pure enum
enum Status
{
    use TranslatableEnum;
    
    case Pending;
    case Approved;
}

Status::selectOptions(); 
// ['Pending' => 'Pending', 'Approved' => 'Approved']

// Backed enum
enum Status: string
{
    use TranslatableEnum;
    
    case Pending = 'pending';
    case Approved = 'approved';
}

Status::selectOptions();
// ['pending' => 'Pending', 'approved' => 'Approved']
```

---

## HTML Output

The trait provides a `toHtml()` method that is fully compatible with Laravel's `Htmlable` interface.

**Note:** The trait itself does **not** implement `Htmlable`, but if your enum implements it, Laravel will automatically call `toHtml()` when the enum is rendered in Blade templates.

```php
use Illuminate\Contracts\Support\Htmlable;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Status: string implements Htmlable
{
    use TranslatableEnum;

    #[Trans('In Progress')]
    case InProgress = 'in_progress';
}

// In Blade template
{{ Status::InProgress }}

// Equivalent to:
{!! Status::InProgress->toHtml() !!}

// Which outputs the escaped label, same as:
{{ Status::InProgress->trans() }}
```

This allows seamless integration with Blade without explicit method calls.

`toHtml()` returns the translated label **HTML-escaped** with Laravel's `e()` helper, so labels containing `&`, `<`, `>` or quotes are rendered as text, never as HTML (e.g. `Tom & Jerry` becomes `Tom &amp; Jerry`). Blade's `{{ }}` does not escape `Htmlable` values again, so the label is escaped exactly once. Use `trans()` when you need the raw, unescaped label.

---

## Filament Integration

Filament labels enums (e.g. the options of a select, table columns and filters) by `getLabel()` of its interface
[`HasLabel`](https://filamentphp.com/docs/5.x/advanced/enums#enum-labels). The trait
`JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel` is the trait `TranslatableEnum`
with `getLabel()` returning `trans()` in the current locale, so the enum is given to Filament as it is:

```php
use Filament\Forms\Components\Select;
use Filament\Support\Contracts\HasLabel;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;
use JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel;

enum Priority: string implements HasLabel
{
    use TranslatableEnumWithLabel;

    #[Trans('Urgent!')]
    case Urgent = 'urgent';
    case Normal = 'normal';
}

Select::make('priority')
    ->options(Priority::class)
    ->required();
```

Filament is not a dependency of the package, install it in your application (`filament/filament` 3.3+, 4 or 5,
the versions supporting Laravel 12 and 13).

---

## Testing

The package uses **PHPUnit** for testing. Run tests with:

```bash
composer test
```

### Code Quality

Check PHP coding standards:

```bash
composer cs
```

Fix coding standards:

```bash
composer cs-fix
```

Run static analysis:

```bash
composer stan
```

---

## How It Works

### Translation Resolution Flow

```
Enum::Case->trans()
    ↓
1. Check for #[Trans()] attribute
    ↓ (found: return label)
    ↓ (not found: continue)
2. Check namespace array in Laravel translator
   (current locale, then fallback locale)
    ↓ (found: return translation)
    ↓ (not found: continue)
3. Apply human-readable fallback
    ↓
Return formatted value
```

### Implementation Details

The package internally:

- **Detects enum type:** Whether the enum is backed (has `value`) or pure (uses `name`)
- **Reflects attributes:** Uses PHP's `ReflectionEnumUnitCase` to read `#[Trans()]` attributes
- **Uses Laravel's translator:** Integrates with `Illuminate\Contracts\Translation\Translator`
- **Formats values:** Converts underscores, dashes, and camelCase to human-readable text
- **Handles Unicode:** Uses `mb_ucfirst()` for multibyte character safety

### Service Provider

The package auto-registers the translator with Laravel's service container:

```php
class TranslatorProvider
{
    public function register(): void
    {
        $this->app->singleton(
            Contracts\Translator::class,
            fn() => $this->app->make(Translator::class),
        );
    }
}
```

This is done automatically — no configuration needed!

---

## Troubleshooting

### Translation Not Found?

**Check the priority order:**

1. **Attribute present?** → `#[Trans('label')]` should match exactly
2. **Language file exists?** → Check `resources/lang/{locale}/enums.php`
3. **Correct translation key?** → Default is `enums.{EnumClass}.{value or name}`
4. **Fallback active?** → Human-readable conversion should apply

The value must be a key of the namespace array; nested formats and JSON translations are not used, see [Translation Lookup](#translation-lookup).

### Custom Namespace Not Working?

Ensure the attribute is applied to the **enum class**, not individual cases:

```php
// ✅ Correct
#[TranslatorNamespace('my.namespace')]
enum MyEnum: string
{
    use TranslatableEnum;
    case MyValue = 'value';
}

// ❌ Incorrect
enum MyEnum: string
{
    use TranslatableEnum;
    
    #[TranslatorNamespace('my.namespace')]
    case MyValue = 'value';
}
```

### Locale Parameter Ignored?

The `locale` parameter only works with **Laravel translator** translations:

```php
// Works if translation exists in language files
MyEnum::MyValue->trans(locale: 'de');

// Falls back to attribute or human-readable (ignores locale parameter)
MyEnum::MyValue->trans(locale: 'de');
```

### Pure vs Backed Enums

**Pure enums** use the `name` property:

```php
enum Status
{
    use TranslatableEnum;
    case Pending; // name: "Pending"
}

// Translation key: enums.Status.Pending
```

**Backed enums** use the `value` property:

```php
enum Status: string
{
    use TranslatableEnum;
    case Pending = 'pending'; // value: "pending"
}

// Translation key: enums.Status.pending
```

---

## API Reference

### Methods

#### `trans(?string $locale = null): string`

Translates the enum case to a human-readable string.

```php
MyEnum::Case->trans();           // Uses default locale
MyEnum::Case->trans(locale: 'de'); // Uses German locale
```

#### `selectOptions(): array`

Returns all enum cases as an associative array for form selects.

```php
MyEnum::selectOptions();
// ['key' => 'Translated Label', ...]
```

#### `toHtml(): string`

Returns the translated string, HTML-escaped with Laravel's `e()` helper. Called automatically by Blade when enum implements `Htmlable`.

```php
MyEnum::Case->toHtml();
// Returns: "Translated Label"

// Label "Tom & Jerry"
MyEnum::Case->toHtml();
// Returns: "Tom &amp; Jerry"
```

### Attributes

#### `#[Trans(string $label)]`

Set a hardcoded translation for an enum case.

```php
#[Trans('My Custom Label')]
case MyValue = 'value';
```

#### `#[TranslatorNamespace(string $path)]`

Set a custom translation namespace for the entire enum (applied to class, not cases).

```php
#[TranslatorNamespace('app.statuses')]
enum MyEnum: string { ... }

// Looks for: app.statuses.{value}
```

---

## Contributing

Contributions are welcome! Please ensure:

- Code passes all tests: `composer test`
- Code standards are met: `composer cs`
- Static analysis passes: `composer stan`

---

## License

MIT License © [Josef Traxler](https://github.com/joseftraxler)

See the [LICENSE](LICENSE) file for details.

---

## Support

- **Issues:** [GitHub Issues](https://github.com/joseftraxler/laravel-enum-translator/issues)
- **Source:** [GitHub Repository](https://github.com/joseftraxler/laravel-enum-translator)

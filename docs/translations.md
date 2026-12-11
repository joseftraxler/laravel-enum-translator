# Translations

- [Language files](#language-files)
- [Keys](#keys)
  - [Values with a dot](#values-with-a-dot)
  - [Int-backed and pure enums](#int-backed-and-pure-enums)
- [Locales](#locales)
- [Custom namespace](#custom-namespace)
- [Missing translations](#missing-translations)
- [Complete translations](#complete-translations)
  - [Checking with PHPStan](#checking-with-phpstan)
- [Troubleshooting](#troubleshooting)

Language files are the source of labels for enums in multiple languages. A case with the attribute
[`#[Label]`](fixed-labels.md) is not looked up in them, see [sources of a label](getting-started.md#sources-of-a-label).

## Language files

By default, the translations of an enum are the array under the fully qualified name of the enum class in
`lang/{locale}/enums.php`, keyed by the values of the enum. The full key of a translation is
`enums.{EnumClass}.{value}`, e.g. `enums.App\Enums\Status.in_progress`.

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

```php
Status::InProgress->trans(locale: 'de'); // "In Bearbeitung"
```

## Keys

Use `Status::class` with `use App\Enums\Status;` as the key of the enum rather than the class name in a string:
the key follows the class when it is renamed or moved, and an IDE navigates from it to the enum.
For the same reason, prefer the cases of the enum as the keys of the translations: `Status::Pending->value`
in a backed enum, `Status::Pending->name` in a pure enum. A string key such as `'pending'` works the same way.

The translations of an enum are an array keyed only by the value. Nested arrays and JSON translations
(`lang/de.json`) with the full key are not used.

### Values with a dot

A value containing a dot is a single flat key of the array, not a nested one:

```php
// lang/en/enums.php
use App\Enums\Permission;

return [
    Permission::class => [
        'users.view' => 'Can view users',
    ],
];
```

```php
Permission::UsersView->trans(); // "Can view users"
Permission::UsersEdit->trans(); // "Users.edit", the fallback label of 'users.edit' without a translation
```

### Int-backed and pure enums

An int-backed enum is translated by its value, a pure enum by the name of the case:

```php
// lang/en/enums.php
use App\Enums\Feature;
use App\Enums\Level;

return [
    Level::class => [
        Level::Beginner->value => 'Beginner', // the key 1
        Level::UpperIntermediate->value => 'Upper intermediate', // the key 2
    ],
    Feature::class => [
        Feature::APIAccess->name => 'API access',
    ],
];
```

Without a translation, both use the [fallback label](fallback-labels.md) made from the name of the case,
e.g. `"Upper Intermediate"`.

## Locales

`trans()` and `selectOptions()` take the label from the requested locale, or the current locale when none is given,
then from the fallback locale (`app.fallback_locale`) when the requested one has no translation of the value:

```php
use Illuminate\Support\Facades\App;

App::setLocale('de');

Status::InProgress->trans(); // "In Bearbeitung"
Status::InProgress->trans(locale: 'en'); // "In progress"
Status::Completed->trans(); // "Completed" from the fallback locale en
```

The default texts of an enum therefore belong to the language file of the fallback locale.

## Custom namespace

The attribute `#[TranslatorNamespace]` on the enum replaces the default namespace `enums.{EnumClass}` by another
key of the translator. The translations are then the array under that key, keyed by the values in the same way:

```php
use JosefTraxler\LaravelEnumTranslator\Attributes\TranslatorNamespace;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

#[TranslatorNamespace('orders.statuses')]
enum OrderStatus: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case Shipped = 'shipped';
}
```

```php
// lang/de/orders.php
use App\Enums\OrderStatus;

return [
    'statuses' => [
        OrderStatus::Pending->value => 'Ausstehend',
        OrderStatus::Shipped->value => 'Versendet',
    ],
];
```

```php
OrderStatus::Shipped->trans(locale: 'de'); // "Versendet"
```

## Missing translations

A value without a translation in the requested (or current) and the fallback locale is reported to Laravel's missing key
handler (`Lang::handleMissingKeysUsing()`) once, by its full key, e.g.
`enums.App\Enums\Status.on_hold` or `orders.statuses.on_hold`. A string returned by the handler is used as the label,
otherwise the enum uses the [fallback label](fallback-labels.md):

```php
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;

// AppServiceProvider::boot()
Lang::handleMissingKeysUsing(function (string $key): ?string {
    Log::warning("Missing translation: {$key}");

    return null; // the fallback label is used
});
```

A case with the attribute `#[Label]` is never reported.

## Complete translations

A plain array may leave out values, which then come from the fallback locale, see [locales](#locales). To require
a translation of every case instead, build the translations with `TranslationMap::fromCases()` and a `match` over
the enum:

```php
// lang/en/enums.php
use App\Enums\Status;
use JosefTraxler\LaravelEnumTranslator\TranslationMap;

return [
    Status::class => TranslationMap::fromCases(Status::class, fn (Status $case) => match ($case) {
        Status::Pending => 'Pending',
        Status::InProgress => 'In progress',
        Status::Completed => 'Completed',
    }),
];
```

`fromCases()` calls the callback for each case and returns the translations of the enum keyed in the same way as
a plain array, by the value of a backed enum or the name of a pure enum. The key of the enum stays in the language
file, so it works with a [custom namespace](#custom-namespace) too. The callback returns a string for every case,
there is no way to leave a case to the fallback locale.

A case missing in the `match` throws `UnhandledMatchError` when Laravel loads the language file. The error is not
caught: every translation from that file fails in that locale, not only those of the enum, and in every other locale
that falls back to it for a missing translation. Laravel does not cache a file that failed to load, so the error
repeats on every lookup. The missing case shows up at the first label rather than as a fallback label in production.

Use `fromCases()` for the locales that translate every case, typically the fallback locale with the default texts.
Keep a plain array for a locale with partial translations that relies on the fallback locale.

### Checking with PHPStan

Add `lang/` to the paths of PHPStan in the application, so a missing case is reported even without a test that
loads the language file:

```neon
# phpstan.neon
parameters:
    paths:
        - app
        - lang
```

A German translation without `Status::Completed` is then reported as:

```php
// lang/de/enums.php
use App\Enums\Status;
use JosefTraxler\LaravelEnumTranslator\TranslationMap;

return [
    Status::class => TranslationMap::fromCases(Status::class, fn (Status $case) => match ($case) {
        Status::Pending => 'Ausstehend',
        Status::InProgress => 'In Bearbeitung',
    }),
];
```

```text
 ------ ---------------------------------------------------
  Line   lang/de/enums.php
 ------ ---------------------------------------------------
  7      Match expression does not handle remaining value:
         App\Enums\Status::Completed
         🪪  match.unhandled
 ------ ---------------------------------------------------
```

The type of `$case` is inferred from the enum class, so `fn ($case) => match ($case) { … }` without the type
is checked as well.

## Troubleshooting

The enum shows the fallback label although it has a translation:

- **The key of the enum** – it is the fully qualified class name (`Status::class`, not `'Status'`), or the key
  given by `#[TranslatorNamespace]`.
- **The keys of the values** – the value of a backed enum (`'in_progress'`, not `InProgress`), the name of the case
  in a pure enum.
- **The format** – the translation is a flat key of the array, not a nested array (`'users' => ['view' => …]`)
  or a JSON translation, see [keys](#keys).
- **The attribute** – `#[TranslatorNamespace]` belongs on the enum, on a case it is ignored.

---

[Documentation](README.md) · Next: [Fixed labels](fixed-labels.md)

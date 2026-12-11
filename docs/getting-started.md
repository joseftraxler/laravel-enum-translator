# Getting started

- [Any enum](#any-enum)
- [Adding the trait](#adding-the-trait)
- [Backed and pure enums](#backed-and-pure-enums)
- [Sources of a label](#sources-of-a-label)

## Any enum

The translator gives the label of any enum, without any change to the enum. Call it through the facade
`JosefTraxler\LaravelEnumTranslator\Facades\Translator`:

```php
use JosefTraxler\LaravelEnumTranslator\Facades\Translator;

Translator::trans(Status::Pending); // "Pending"
Translator::trans(Status::Pending, 'de'); // "Ausstehend" with the German translations
```

or inject the contract `JosefTraxler\LaravelEnumTranslator\Contracts\Translator`:

```php
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator;

final class StatusPresenter
{
    public function __construct(
        private readonly Translator $translator,
    ) {
    }

    public function label(Status $status): string
    {
        return $this->translator->trans($status);
    }
}
```

This works for enums you cannot change, e.g. enums of other packages. The traits below are a shortcut on top
of the translator: they add `trans()` and other methods to the enum itself.

## Adding the trait

Add the trait `TranslatableEnum` to an enum:

```php
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum Status: string
{
    use TranslatableEnum;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
```

The enum gets the label of a case with `trans()` and the labels of all cases with `selectOptions()`, both optionally
in another locale:

```php
Status::InProgress->trans(); // "In progress"
Status::InProgress->trans(locale: 'de'); // "In progress" until a German translation is added
Status::selectOptions(); // ['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed']
```

The trait also has `toHtml()`, so an enum implementing `Htmlable` is printed as its label in Blade,
see [displaying labels](displaying-labels.md#blade).

The examples in this documentation show the result of an expression in a comment after it, strings in quotes.

## Backed and pure enums

The trait works with string-backed, int-backed and pure enums. A case is identified by its value, or by its name
in a pure enum, which is the key of its translation and of its select option. The [fallback label](fallback-labels.md)
is made from the value of a string-backed enum. The value of an int-backed enum (e.g. `1`) means nothing to a reader,
so its fallback label is made from the name of the case, as in a pure enum:

| Enum          | Key of the translation and the option | Fallback label from  |
|---------------|---------------------------------------|----------------------|
| string-backed | `Status::InProgress->value`           | the value            |
| int-backed    | `Level::UpperIntermediate->value`     | the name of the case |
| pure          | `Feature::APIAccess->name`            | the name of the case |

```php
enum Level: int
{
    use TranslatableEnum;

    case Beginner = 1;
    case UpperIntermediate = 2;
}

Level::UpperIntermediate->trans(); // "Upper Intermediate"
Level::selectOptions(); // [1 => 'Beginner', 2 => 'Upper Intermediate']
```

## Sources of a label

A label is taken from the first source that has it:

1. **the attribute [`#[Label]`](fixed-labels.md)** of the case,
2. **the Laravel [translator](translations.md)** – the requested (or current) locale, then the fallback locale,
3. **the [fallback label](fallback-labels.md)** made from the value or the name of the case.

The order is intentional. The attribute is a fixed label for enums in a single language: it takes precedence
over language files and ignores the locale, and a case with it does not ask the translator, so it costs no lookups
and is never reported to the missing key handler. An enum in multiple languages uses language files instead,
and its default text belongs to the language file of the fallback locale, not to the attribute.

The fallback label keeps every case readable when it has neither, e.g. an enum whose values already read well,
or a case whose translation has not been written yet.

---

[Documentation](README.md) · Next: [Translations](translations.md)

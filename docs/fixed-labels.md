# Fixed labels

- [The attribute Label](#the-attribute-label)
- [Precedence and locales](#precedence-and-locales)

## The attribute Label

An enum in a single language can define its labels with the `#[Label]` attribute on its cases, without a language file:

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
Priority::selectOptions(); // ['low' => 'Low', 'normal' => 'Normal', 'high' => 'Urgent']
```

A case with the attribute does not ask the translator, so it costs no lookups and is never reported to the
[missing key handler](translations.md#missing-translations). Give the attribute to all cases of such an enum:
a case without it is looked up in the language files and, when it has no translation there, reported as missing
before it gets its [fallback label](fallback-labels.md).

The attribute `#[Trans]` is a deprecated alias of `#[Label]` and still works the same way; it will be removed
in 2.0, so replace it with `#[Label]`.

## Precedence and locales

The attribute takes precedence over the language files and ignores the locale:

```php
Priority::High->trans(locale: 'de'); // "Urgent"
```

So it is not a default text for the language files: a translation of a case with the attribute is never used.
An enum in multiple languages uses [translations](translations.md) without the attribute, and its default texts
belong to the language file of the fallback locale.

---

[Documentation](README.md) · Next: [Fallback labels](fallback-labels.md)

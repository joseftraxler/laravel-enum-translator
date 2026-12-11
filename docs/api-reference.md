# API reference

- [TranslatableEnum](#translatableenum)
- [TranslatableEnumWithLabel](#translatableenumwithlabel)
- [TranslationMap](#translationmap)
- [Translator](#translator)
- [Attributes](#attributes)

## TranslatableEnum

`JosefTraxler\LaravelEnumTranslator\TranslatableEnum`, a trait for enums.

| Method                                                | Returns                                                                                                |
|-------------------------------------------------------|--------------------------------------------------------------------------------------------------------|
| `trans(?string $locale = null): string`               | the label of the case in the given locale, or the current one                                          |
| `static selectOptions(?string $locale = null): array` | the labels of all cases keyed by the value, or the name in a pure enum                                 |
| `toHtml(): string`                                    | the label in the current locale escaped with `e()`, printed by Blade when the enum implements `Htmlable` |

## TranslatableEnumWithLabel

`JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel` extends `TranslatableEnum`
with `getLabel()` for an enum implementing the `HasLabel` interface of [Filament](integrations/filament.md).

| Method               | Returns                                     |
|----------------------|---------------------------------------------|
| `getLabel(): string` | the label of the case in the current locale |

## TranslationMap

`JosefTraxler\LaravelEnumTranslator\TranslationMap`, a helper for language files,
see [complete translations](translations.md#complete-translations).

| Method                                                 | Returns                                                                                                   |
|--------------------------------------------------------|-----------------------------------------------------------------------------------------------------------|
| `static fromCases(string $enum, Closure $label): array` | the labels returned by `$label` for all cases of `$enum`, keyed by the value, or the name in a pure enum |

`$enum` is `class-string<T>` of an enum `T`, `$label` is `Closure(T): string`. An exception thrown by `$label`,
such as `UnhandledMatchError` of a missing case, is not caught.

## Translator

The facade `JosefTraxler\LaravelEnumTranslator\Facades\Translator` of the contract
`JosefTraxler\LaravelEnumTranslator\Contracts\Translator`, for any enum, see [any enum](getting-started.md#any-enum)
and [customization](customization.md).

| Method                                                  | Returns                                                       |
|---------------------------------------------------------|---------------------------------------------------------------|
| `trans(UnitEnum $enum, ?string $locale = null): string` | the label of any case in the given locale, or the current one |

## Attributes

| Attribute                                      | Target   | Effect                                                                                               |
|------------------------------------------------|----------|------------------------------------------------------------------------------------------------------|
| `Attributes\Label(string $label)`              | a case   | a [fixed label](fixed-labels.md) in every locale                                                     |
| `Attributes\TranslatorNamespace(string $path)` | the enum | the [namespace](translations.md#custom-namespace) of its translations instead of `enums.{EnumClass}` |

`Attributes\Trans(string $label)` is a deprecated alias of `Attributes\Label` and will be removed in 2.0.

---

[Documentation](README.md)

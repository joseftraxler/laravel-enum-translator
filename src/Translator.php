<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelEnumTranslator;

use Illuminate\Contracts\Translation\Translator as LaravelTranslator;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorInterface;
use UnitEnum;

class Translator implements TranslatorInterface
{
    /**
     * Labels from the Label attribute by enum class and case name, null when the case has none.
     * Attributes are code and cannot change at runtime, so the cache stays valid for the whole
     * process and is bounded by the number of enum cases.
     *
     * @var array<class-string<UnitEnum>, array<string, string|null>>
     */
    private array $attributeLabels = [];

    /**
     * Resolved translator namespaces by enum class.
     *
     * @var array<class-string<UnitEnum>, string>
     */
    private array $namespaces = [];

    public function __construct(
        private readonly LaravelTranslator $laravelTranslator,
    ) {
    }

    public function trans(UnitEnum $enum, ?string $locale = null): string
    {
        return $this->transByAttribute($enum)
            ?? $this->transByTranslator($enum, $locale)
            ?? $this->humanReadableValue($enum);
    }

    public function transByAttribute(UnitEnum $enum): ?string
    {
        $labels = $this->attributeLabels[$enum::class] ?? [];

        // A cached null means the case has no attribute
        if (array_key_exists($enum->name, $labels)) {
            return $labels[$enum->name];
        }

        $ref = new \ReflectionEnumUnitCase($enum, $enum->name);
        // Also finds the deprecated Trans, a subclass of Label; the first attribute wins
        $attributes = $ref->getAttributes(Attributes\Label::class, \ReflectionAttribute::IS_INSTANCEOF);
        $label = isset($attributes[0]) ? $attributes[0]->newInstance()->label : null;

        return $this->attributeLabels[$enum::class][$enum->name] = $label;
    }

    public function transByTranslator(
        UnitEnum $enum,
        ?string $locale = null,
    ): ?string {
        $namespace = $this->namespaces[$enum::class] ??= $this->resolveNamespace($enum);
        $value = $this->getEnumValue($enum);
        $laravelTranslator = $this->laravelTranslator;

        // Translations live in the namespace array with the enum value as a flat key.
        // Laravel reads every dot in a key as a nesting level, so the full key would miss
        // values such as 'users.view'; the namespace array is searched instead. Each locale
        // is tried on its own, because Laravel returns the namespace array of the current
        // locale even when it lacks the value, which would skip the fallback locale.
        $locales = [$locale];

        if (method_exists($laravelTranslator, 'getFallback')) {
            $fallback = $laravelTranslator->getFallback();

            if (is_string($fallback) && $fallback !== ($locale ?? $laravelTranslator->getLocale())) {
                $locales[] = $fallback;
            }
        }

        foreach ($locales as $candidateLocale) {
            // A missing namespace must not reach the missing key handler
            if ($this->translationExists($namespace, $candidateLocale, fallback: false) === false) {
                continue;
            }

            $translations = $laravelTranslator->get($namespace, locale: $candidateLocale);
            $candidate = is_array($translations) ? ($translations[$value] ?? null) : null;

            if (is_string($candidate)) {
                return $candidate;
            }
        }

        // Reports the missing translation to the missing key handler once, by its full key.
        // The full key is only requested when it resolves to nothing in any locale, so a nested
        // or JSON translation is never used and the result can only come from the handler.
        $key = $namespace . '.' . $value;

        if ($this->translationExists($key, $locale, fallback: true) !== false) {
            return null;
        }

        $candidate = $laravelTranslator->get($key, locale: $locale);

        if ($candidate === $key || ! is_string($candidate)) {
            return null;
        }

        return $candidate;
    }

    public function humanReadableValue(UnitEnum $enum): string
    {
        // An int value means nothing as a label, so int-backed enums use the case name
        $original = $enum instanceof \BackedEnum && is_string($enum->value)
            ? $enum->value
            : $enum->name;
        $value = str_replace(['_', '-'], ' ', $original);

        // Uppercase words are acronyms and keep their case
        if (strtoupper($value) === $value) {
            $value = trim($this->collapseSpaces($value));

            // A value made only of separators would end up as an empty label
            return $value === '' ? $original : $value;
        }

        // Splits before an uppercase letter that does not follow another one,
        // and before the last letter of an acronym followed by a word (XMLParser),
        // unless that letter only forms the plural of the acronym (UserIDs)
        $value = (string) preg_replace(
            '/(?<!^)(?<![A-Z])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])(?![A-Z]s(?![a-z]))/',
            ' ',
            $value,
        );
        $value = trim($this->collapseSpaces($value));
        $value = mb_ucfirst($value);

        return $value;
    }

    private function resolveNamespace(UnitEnum $enum): string
    {
        $ref = new \ReflectionEnum($enum);
        $attributes = $ref->getAttributes(Attributes\TranslatorNamespace::class);

        $namespace = isset($attributes[0])
            ? $attributes[0]->newInstance()->path
            : 'enums.' . $enum::class;

        return rtrim($namespace, '.');
    }

    /**
     * Checks a key without triggering the missing key handler,
     * or returns null when the translator cannot check it.
     */
    private function translationExists(string $key, ?string $locale, bool $fallback): ?bool
    {
        $laravelTranslator = $this->laravelTranslator;

        if (! method_exists($laravelTranslator, 'has')) {
            return null;
        }

        return $laravelTranslator->has($key, $locale, $fallback) === true;
    }

    /**
     * Merges spaces from consecutive separators, or from a separator
     * followed by a camelCase boundary, into a single space.
     */
    private function collapseSpaces(string $value): string
    {
        return (string) preg_replace('/ {2,}/', ' ', $value);
    }

    private function getEnumValue(UnitEnum $enum): string
    {
        if ($enum instanceof \BackedEnum) {
            return (string) $enum->value;
        }
        return $enum->name;
    }
}

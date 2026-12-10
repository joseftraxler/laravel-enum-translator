<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelEnumTranslator;

use Illuminate\Contracts\Translation\Translator as LaravelTranslator;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorInterface;
use UnitEnum;

class Translator implements TranslatorInterface
{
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
        $ref = new \ReflectionEnumUnitCase($enum, $enum->name);
        $attributes = $ref->getAttributes(Attributes\Trans::class);

        if (! isset($attributes[0])) {
            return null;
        }

        return $attributes[0]->newInstance()->label;
    }

    public function transByTranslator(
        UnitEnum $enum,
        ?string $locale = null,
    ): ?string {
        $ref = new \ReflectionEnum($enum);
        $attributes = $ref->getAttributes(Attributes\TranslatorNamespace::class);

        $namespace = isset($attributes[0])
            ? $attributes[0]->newInstance()->path
            : 'enums.' . $enum::class;

        $namespace = rtrim($namespace, '.');
        $value = $this->getEnumValue($enum);

        if (str_contains($value, '.')) {
            return $this->transDottedValue($namespace, $value, $locale);
        }

        $key = $namespace . '.' . $value;

        $candidate = $this->laravelTranslator->get($key, locale: $locale);

        if ($candidate === $key || ! is_string($candidate)) {
            return null;
        }

        return $candidate;
    }

    public function humanReadableValue(UnitEnum $enum): string
    {
        $value = $this->getEnumValue($enum);

        if (strtoupper($value) === $value) {
            return $value;
        }

        $value = str_replace(['_', '-'], ' ', $value);
        $value = (string) preg_replace('/(?<!^)(?<![A-Z])([A-Z])/', ' $1', $value);
        $value = trim($value);
        $value = mb_ucfirst($value);

        return $value;
    }

    /**
     * Laravel reads every dot in a key as a nesting level, so a value such as
     * 'users.view' is only looked up as a flat key of the namespace array.
     * The fallback locale is tried explicitly, because the namespace array of the
     * current locale is returned even when it lacks the value.
     */
    private function transDottedValue(string $namespace, string $value, ?string $locale): ?string
    {
        $laravelTranslator = $this->laravelTranslator;
        $locales = [$locale];

        if (method_exists($laravelTranslator, 'getFallback')) {
            $fallback = $laravelTranslator->getFallback();

            if (is_string($fallback) && $fallback !== ($locale ?? $laravelTranslator->getLocale())) {
                $locales[] = $fallback;
            }
        }

        foreach ($locales as $candidateLocale) {
            // A missing namespace must not reach the missing key handler
            if ($this->translationExists($namespace, $candidateLocale) === false) {
                continue;
            }

            $translations = $laravelTranslator->get($namespace, locale: $candidateLocale);
            $candidate = is_array($translations) ? ($translations[$value] ?? null) : null;

            if (is_string($candidate)) {
                return $candidate;
            }
        }

        // Reports the missing translation to the missing key handler once, by its full key.
        // The full key is only requested when it resolves to nothing, so a nested or JSON
        // translation is never used and the result can only come from the handler.
        $key = $namespace . '.' . $value;

        if ($this->translationExists($key, $locale) !== false) {
            return null;
        }

        $candidate = $laravelTranslator->get($key, locale: $locale);

        if ($candidate === $key || ! is_string($candidate)) {
            return null;
        }

        return $candidate;
    }

    /**
     * Checks a key without triggering the missing key handler,
     * or returns null when the translator cannot check it.
     */
    private function translationExists(string $key, ?string $locale): ?bool
    {
        $laravelTranslator = $this->laravelTranslator;

        if (! method_exists($laravelTranslator, 'has')) {
            return null;
        }

        return $laravelTranslator->has($key, $locale) === true;
    }

    private function getEnumValue(UnitEnum $enum): string
    {
        if ($enum instanceof \BackedEnum) {
            return (string) $enum->value;
        }
        return $enum->name;
    }
}

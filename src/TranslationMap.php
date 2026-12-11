<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelEnumTranslator;

final class TranslationMap
{
    /**
     * Maps every case of the enum to its label, keyed like selectOptions(): by the value of a backed enum,
     * by the name of a pure enum. Meant for a language file, where a match over the enum in the callback
     * makes a missing case an error, reported by PHPStan and thrown as UnhandledMatchError on loading.
     *
     * @template T of \UnitEnum
     *
     * @param class-string<T> $enum
     * @param \Closure(T): string $label
     *
     * @return array<int|string, string>
     */
    public static function fromCases(string $enum, \Closure $label): array
    {
        $translations = [];
        foreach ($enum::cases() as $case) {
            $translations[$case instanceof \BackedEnum ? $case->value : $case->name] = $label($case);
        }
        return $translations;
    }
}

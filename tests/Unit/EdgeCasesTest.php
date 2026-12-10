<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Stubs\FakeTranslator;
use UnitEnum;

// Documents the current fallback behaviour for unusual enum values.
// Known deviations from the intended behaviour are tracked in #4, #6 and #7.
final class EdgeCasesTest extends TestCase
{
    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function unitEnumEdgeCases(): iterable
    {
        yield 'consecutive uppercase letters (#6)' => [TestExampleEnum::XMLParser, 'XMLParser'];
        yield 'numbers mixed with text' => [TestExampleEnum::Version2Beta, 'Version2 Beta'];
        yield 'trailing uppercase word' => [TestExampleEdgeCasesEnum::ConsecutiveUPPERCASE, 'Consecutive UPPERCASE'];
        yield 'camelCase' => [TestExampleEdgeCasesEnum::camelCaseValue, 'Camel Case Value'];
        yield 'snake_case' => [TestExampleEdgeCasesEnum::snake_case_value, 'Snake case value'];
        yield 'mixed case with underscore (#7)' => [
            TestExampleEdgeCasesEnum::MixedCase_WithUnderscore,
            'Mixed Case  With Underscore',
        ];
        yield 'digit inside word' => [TestExampleEdgeCasesEnum::Number2WithDigits, 'Number2 With Digits'];
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function backedEnumEdgeCases(): iterable
    {
        yield 'uppercase acronym with underscore' => [TestExampleBackedEnum::XMLParser, 'XML parser'];
        yield 'numbers mixed with text' => [TestExampleBackedEnum::Version2Beta, 'Version2 beta'];
        yield 'uppercase with underscore (#4)' => [
            TestExampleEdgeCasesBackedEnum::ConsecutiveUPPERCASE,
            'CONSECUTIVE_UPPERCASE',
        ];
        yield 'snake_case value' => [TestExampleEdgeCasesBackedEnum::camelCaseValue, 'Camel case value'];
        yield 'snake_case value of snake_case case' => [
            TestExampleEdgeCasesBackedEnum::snake_case_value,
            'Snake case value',
        ];
        yield 'snake_case value of mixed case' => [
            TestExampleEdgeCasesBackedEnum::MixedCase_WithUnderscore,
            'Mixed case with underscore',
        ];
        yield 'standalone digit' => [TestExampleEdgeCasesBackedEnum::Number2WithDigits, 'Number 2 with digits'];
    }

    #[Test]
    #[DataProvider('unitEnumEdgeCases')]
    public function formatsFallbackForUnitEnumEdgeCases(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, (new Translator(new FakeTranslator()))->trans($enum));
    }

    #[Test]
    #[DataProvider('backedEnumEdgeCases')]
    public function formatsFallbackForBackedEnumEdgeCases(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, (new Translator(new FakeTranslator()))->trans($enum));
    }
}

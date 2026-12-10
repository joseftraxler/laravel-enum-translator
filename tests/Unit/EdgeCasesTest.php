<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Stubs\FakeTranslator;
use UnitEnum;

// Documents the current fallback behaviour for unusual enum values.
// Known deviations from the intended behaviour are tracked in #6.
final class EdgeCasesTest extends TestCase
{
    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataFormatsPureEnumNameAsFallbackLabelProvider(): iterable
    {
        yield "'XMLParser' stays 'XMLParser' (current behaviour, see #6)" => [
            TestExampleEnum::XMLParser,
            'XMLParser',
        ];
        yield "'Version2Beta' becomes 'Version2 Beta'" => [
            TestExampleEnum::Version2Beta,
            'Version2 Beta',
        ];
        yield "'ConsecutiveUPPERCASE' becomes 'Consecutive UPPERCASE'" => [
            TestExampleEdgeCasesEnum::ConsecutiveUPPERCASE,
            'Consecutive UPPERCASE',
        ];
        yield "'camelCaseValue' becomes 'Camel Case Value'" => [
            TestExampleEdgeCasesEnum::camelCaseValue,
            'Camel Case Value',
        ];
        yield "'snake_case_value' becomes 'Snake case value'" => [
            TestExampleEdgeCasesEnum::snake_case_value,
            'Snake case value',
        ];
        yield "'MixedCase_WithUnderscore' becomes 'Mixed Case With Underscore'" => [
            TestExampleEdgeCasesEnum::MixedCase_WithUnderscore,
            'Mixed Case With Underscore',
        ];
        yield "'a_B' becomes 'A B'" => [
            TestExampleEdgeCasesEnum::a_B,
            'A B',
        ];
        yield "'in__progress' becomes 'In progress'" => [
            TestExampleEdgeCasesEnum::in__progress,
            'In progress',
        ];
        yield "'Number2WithDigits' becomes 'Number2 With Digits'" => [
            TestExampleEdgeCasesEnum::Number2WithDigits,
            'Number2 With Digits',
        ];
        yield "'PDF' stays 'PDF'" => [
            TestExampleEnum::PDF,
            'PDF',
        ];
        yield "'STATUS_OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesEnum::STATUS_OPEN,
            'STATUS OPEN',
        ];
        yield "'STATUS__OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesEnum::STATUS__OPEN,
            'STATUS OPEN',
        ];
    }

    #[DataProvider('dataFormatsPureEnumNameAsFallbackLabelProvider')]
    public function testFormatsPureEnumNameAsFallbackLabel(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, (new Translator(new FakeTranslator()))->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataFormatsBackedEnumValueAsFallbackLabelProvider(): iterable
    {
        yield "'XML_parser' becomes 'XML parser'" => [
            TestExampleBackedEnum::XMLParser,
            'XML parser',
        ];
        yield "'version2_beta' becomes 'Version2 beta'" => [
            TestExampleBackedEnum::Version2Beta,
            'Version2 beta',
        ];
        yield "'CONSECUTIVE_UPPERCASE' becomes 'CONSECUTIVE UPPERCASE'" => [
            TestExampleEdgeCasesBackedEnum::ConsecutiveUPPERCASE,
            'CONSECUTIVE UPPERCASE',
        ];
        yield "'camel_case_value' becomes 'Camel case value'" => [
            TestExampleEdgeCasesBackedEnum::camelCaseValue,
            'Camel case value',
        ];
        yield "'snake_case_value' becomes 'Snake case value'" => [
            TestExampleEdgeCasesBackedEnum::snake_case_value,
            'Snake case value',
        ];
        yield "'mixed_case_with_underscore' becomes 'Mixed case with underscore'" => [
            TestExampleEdgeCasesBackedEnum::MixedCase_WithUnderscore,
            'Mixed case with underscore',
        ];
        yield "'mixedCase_WithUnderscore' becomes 'Mixed Case With Underscore'" => [
            TestExampleEdgeCasesBackedEnum::MixedCaseWithUnderscore,
            'Mixed Case With Underscore',
        ];
        yield "'a_B' becomes 'A B'" => [
            TestExampleEdgeCasesBackedEnum::LowerUpper,
            'A B',
        ];
        yield "'in__progress' becomes 'In progress'" => [
            TestExampleEdgeCasesBackedEnum::InProgressDoubleUnderscore,
            'In progress',
        ];
        yield "'in-_progress' becomes 'In progress'" => [
            TestExampleEdgeCasesBackedEnum::InProgressDashUnderscore,
            'In progress',
        ];
        yield "'number_2_with_digits' becomes 'Number 2 with digits'" => [
            TestExampleEdgeCasesBackedEnum::Number2WithDigits,
            'Number 2 with digits',
        ];
        yield "'USA' stays 'USA'" => [
            TestExampleBackedEnum::USA,
            'USA',
        ];
        yield "'STATUS_OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesBackedEnum::StatusOpen,
            'STATUS OPEN',
        ];
        yield "'STATUS-OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesBackedEnum::StatusOpenDashed,
            'STATUS OPEN',
        ];
        yield "'STATUS__OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesBackedEnum::StatusOpenDoubleUnderscore,
            'STATUS OPEN',
        ];
        yield "'STATUS_-OPEN' becomes 'STATUS OPEN'" => [
            TestExampleEdgeCasesBackedEnum::StatusOpenUnderscoreDash,
            'STATUS OPEN',
        ];
        yield "'_' stays '_'" => [
            TestExampleEdgeCasesBackedEnum::Underscore,
            '_',
        ];
        yield "'__' stays '__'" => [
            TestExampleEdgeCasesBackedEnum::DoubleUnderscore,
            '__',
        ];
    }

    #[DataProvider('dataFormatsBackedEnumValueAsFallbackLabelProvider')]
    public function testFormatsBackedEnumValueAsFallbackLabel(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, (new Translator(new FakeTranslator()))->trans($enum));
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleIntBackedEnum;
use Tests\Stubs\FakeTranslator;
use UnitEnum;

// Documents the fallback behaviour for unusual enum values.
final class EdgeCasesTest extends TestCase
{
    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataFormatsPureEnumNameAsFallbackLabelProvider(): iterable
    {
        yield "'XMLParser' becomes 'XML Parser'" => [
            TestExampleEnum::XMLParser,
            'XML Parser',
        ];
        yield "'HTTPRequest' becomes 'HTTP Request'" => [
            TestExampleEdgeCasesEnum::HTTPRequest,
            'HTTP Request',
        ];
        yield "'getHTTPResponse' becomes 'Get HTTP Response'" => [
            TestExampleEdgeCasesEnum::getHTTPResponse,
            'Get HTTP Response',
        ];
        yield "'fooBAR_baz' becomes 'Foo BAR baz'" => [
            TestExampleEdgeCasesEnum::fooBAR_baz,
            'Foo BAR baz',
        ];
        yield "'XMLHttpRequest' becomes 'XML Http Request'" => [
            TestExampleEdgeCasesEnum::XMLHttpRequest,
            'XML Http Request',
        ];
        yield "'ÚčetníDoklad' becomes 'Účetní Doklad'" => [
            TestExampleEdgeCasesEnum::ÚčetníDoklad,
            'Účetní Doklad',
        ];
        yield "'UserIDs' becomes 'User IDs'" => [
            TestExampleEdgeCasesEnum::UserIDs,
            'User IDs',
        ];
        yield "'ListAPIs' becomes 'List APIs'" => [
            TestExampleEdgeCasesEnum::ListAPIs,
            'List APIs',
        ];
        yield "'getURLs' becomes 'Get URLs'" => [
            TestExampleEdgeCasesEnum::getURLs,
            'Get URLs',
        ];
        yield "'PDFsExport' becomes 'PDFs Export'" => [
            TestExampleEdgeCasesEnum::PDFsExport,
            'PDFs Export',
        ];
        yield "'UserIDsList' becomes 'User IDs List'" => [
            TestExampleEdgeCasesEnum::UserIDsList,
            'User IDs List',
        ];
        yield "'ATest' becomes 'A Test'" => [
            TestExampleEdgeCasesEnum::ATest,
            'A Test',
        ];
        yield "'IOError' becomes 'IO Error'" => [
            TestExampleEdgeCasesEnum::IOError,
            'IO Error',
        ];
        yield "'HTTP2Request' becomes 'HTTP2 Request'" => [
            TestExampleEdgeCasesEnum::HTTP2Request,
            'HTTP2 Request',
        ];
        yield "'S3Bucket' becomes 'S3 Bucket'" => [
            TestExampleEdgeCasesEnum::S3Bucket,
            'S3 Bucket',
        ];
        yield "'XMLSchema' becomes 'XML Schema'" => [
            TestExampleEdgeCasesEnum::XMLSchema,
            'XML Schema',
        ];
        yield "'APISettings' becomes 'API Settings'" => [
            TestExampleEdgeCasesEnum::APISettings,
            'API Settings',
        ];
        yield "'HTTPs' stays 'HTTPs'" => [
            TestExampleEdgeCasesEnum::HTTPs,
            'HTTPs',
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
        yield "'XMLParser' becomes 'XML Parser'" => [
            TestExampleEdgeCasesBackedEnum::AcronymFollowedByWord,
            'XML Parser',
        ];
        yield "'getHTTPResponse' becomes 'Get HTTP Response'" => [
            TestExampleEdgeCasesBackedEnum::AcronymInMiddle,
            'Get HTTP Response',
        ];
        yield "'fooBAR_baz' becomes 'Foo BAR baz'" => [
            TestExampleEdgeCasesBackedEnum::AcronymBeforeUnderscore,
            'Foo BAR baz',
        ];
        yield "'ÚčetníDoklad' becomes 'Účetní Doklad'" => [
            TestExampleEdgeCasesBackedEnum::Diacritics,
            'Účetní Doklad',
        ];
        yield "'UserIDs' becomes 'User IDs'" => [
            TestExampleEdgeCasesBackedEnum::PluralAcronym,
            'User IDs',
        ];
        yield "'PDFs_export' becomes 'PDFs export'" => [
            TestExampleEdgeCasesBackedEnum::PluralAcronymBeforeUnderscore,
            'PDFs export',
        ];
        yield "'XMLSchema' becomes 'XML Schema'" => [
            TestExampleEdgeCasesBackedEnum::AcronymFollowedByWordStartingWithS,
            'XML Schema',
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

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataFormatsIntBackedEnumNameAsFallbackLabelProvider(): iterable
    {
        yield "'InProgress' = 1 becomes 'In Progress'" => [
            TestExampleIntBackedEnum::InProgress,
            'In Progress',
        ];
        yield "'XMLParser' = 2 becomes 'XML Parser'" => [
            TestExampleIntBackedEnum::XMLParser,
            'XML Parser',
        ];
        yield "'STATUS_OPEN' = 3 becomes 'STATUS OPEN'" => [
            TestExampleIntBackedEnum::STATUS_OPEN,
            'STATUS OPEN',
        ];
        yield "'in__progress' = 4 becomes 'In progress'" => [
            TestExampleIntBackedEnum::in__progress,
            'In progress',
        ];
    }

    #[TestDox('Formats int-backed enum name as fallback label')]
    #[DataProvider('dataFormatsIntBackedEnumNameAsFallbackLabelProvider')]
    public function testFormatsIntBackedEnumNameAsFallbackLabel(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, (new Translator(new FakeTranslator()))->trans($enum));
    }
}

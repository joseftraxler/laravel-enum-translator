<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Facade;
use JosefTraxler\LaravelEnumTranslator\Facades\Translator as TranslatorFacade;
use JosefTraxler\LaravelEnumTranslator\TranslationMap;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleDottedBackedEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleIntBackedEnum;
use Tests\Examples\TestExampleSelectableBackedEnum;
use Tests\Examples\TestExampleSelectableEnum;
use Tests\Examples\TestExampleSelectableIntBackedEnum;
use Tests\Stubs\FakeTranslator;
use UnitEnum;

final class TranslationMapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // selectOptions() resolves the translator through the facade, a swapped instance needs no application.
        Facade::clearResolvedInstances();
        TranslatorFacade::swap(new Translator(new FakeTranslator()));
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();

        parent::tearDown();
    }

    #[TestDox('Maps string-backed enum to labels keyed by value')]
    public function testMapsStringBackedEnumToLabelsKeyedByValue(): void
    {
        $translations = TranslationMap::fromCases(
            TestExampleDottedBackedEnum::class,
            fn (TestExampleDottedBackedEnum $case): string => match ($case) {
                TestExampleDottedBackedEnum::UsersView => 'Can view users',
                TestExampleDottedBackedEnum::UsersEdit => 'Can edit users',
                TestExampleDottedBackedEnum::UsersDelete => 'Can delete users',
                TestExampleDottedBackedEnum::Pending => 'Pending',
            },
        );

        self::assertSame(
            [
                'users.view' => 'Can view users',
                'users.edit' => 'Can edit users',
                'users.delete' => 'Can delete users',
                'pending' => 'Pending',
            ],
            $translations,
        );
    }

    #[TestDox('Maps int-backed enum to labels keyed by value')]
    public function testMapsIntBackedEnumToLabelsKeyedByValue(): void
    {
        $translations = TranslationMap::fromCases(
            TestExampleIntBackedEnum::class,
            fn (TestExampleIntBackedEnum $case): string => match ($case) {
                TestExampleIntBackedEnum::InProgress => 'In progress',
                TestExampleIntBackedEnum::XMLParser => 'XML parser',
                TestExampleIntBackedEnum::STATUS_OPEN => 'Open',
                TestExampleIntBackedEnum::in__progress => 'Still in progress',
            },
        );

        self::assertSame(
            [
                1 => 'In progress',
                2 => 'XML parser',
                3 => 'Open',
                4 => 'Still in progress',
            ],
            $translations,
        );
    }

    public function testMapsPureEnumToLabelsKeyedByName(): void
    {
        $translations = TranslationMap::fromCases(
            TestExampleEnum::class,
            fn (TestExampleEnum $case): string => match ($case) {
                TestExampleEnum::InProgress => 'In progress',
                TestExampleEnum::PDF => 'PDF document',
                TestExampleEnum::XMLParser => 'XML parser',
                TestExampleEnum::Version2Beta => 'Version 2 beta',
            },
        );

        self::assertSame(
            [
                'InProgress' => 'In progress',
                'PDF' => 'PDF document',
                'XMLParser' => 'XML parser',
                'Version2Beta' => 'Version 2 beta',
            ],
            $translations,
        );
    }

    /**
     * @return iterable<string, array{class-string<TestExampleSelectableEnum|TestExampleSelectableBackedEnum|TestExampleSelectableIntBackedEnum>}>
     */
    public static function dataKeysLabelsLikeSelectOptionsProvider(): iterable
    {
        yield 'pure enum' => [TestExampleSelectableEnum::class];
        yield 'string-backed enum with numeric values' => [TestExampleSelectableBackedEnum::class];
        yield 'int-backed enum' => [TestExampleSelectableIntBackedEnum::class];
    }

    /**
     * @param class-string<TestExampleSelectableEnum|TestExampleSelectableBackedEnum|TestExampleSelectableIntBackedEnum> $enum
     */
    #[TestDox('Keys labels like selectOptions()')]
    #[DataProvider('dataKeysLabelsLikeSelectOptionsProvider')]
    public function testKeysLabelsLikeSelectOptions(string $enum): void
    {
        $translations = TranslationMap::fromCases($enum, fn (UnitEnum $case): string => $case->name);

        self::assertSame(array_keys($enum::selectOptions()), array_keys($translations));
    }

    public function testCallsCallbackOnceForEachCaseInOrderOfCases(): void
    {
        $calledWith = [];

        TranslationMap::fromCases(
            TestExampleIntBackedEnum::class,
            function (TestExampleIntBackedEnum $case) use (&$calledWith): string {
                $calledWith[] = $case;

                return $case->name;
            },
        );

        self::assertSame(TestExampleIntBackedEnum::cases(), $calledWith);
    }

    #[TestDox('Lets UnhandledMatchError of case missing in callback propagate')]
    public function testLetsUnhandledMatchErrorOfCaseMissingInCallbackPropagate(): void
    {
        $this->expectException(\UnhandledMatchError::class);
        $this->expectExceptionMessage('Unhandled match case ' . TestExampleDottedBackedEnum::class . '::UsersEdit');

        // Stands in for an incomplete match, which PHPStan reports here just as in a language file
        $label = fn (TestExampleDottedBackedEnum $case): string => $case === TestExampleDottedBackedEnum::UsersView
            ? 'Can view users'
            : throw new \UnhandledMatchError('Unhandled match case ' . $case::class . '::' . $case->name);

        TranslationMap::fromCases(TestExampleDottedBackedEnum::class, $label);
    }
}

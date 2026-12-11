<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator as LaravelTranslator;
use JosefTraxler\LaravelEnumTranslator\TranslationMap;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleCustomNamespaceDottedBackedEnum;
use Tests\Examples\TestExampleDottedBackedEnum;
use Tests\Examples\TestExampleIntBackedEnum;
use Tests\Examples\TestExampleSimpleEnum;
use UnitEnum;

// Runs against the real Laravel translator, because its dot semantics,
// per-key fallback locale and missing key handler cannot be faked faithfully.
final class LaravelTranslatorTest extends TestCase
{
    private ArrayLoader $loader;
    private LaravelTranslator $laravelTranslator;
    private Translator $translator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loader = new ArrayLoader();

        $this->laravelTranslator = new LaravelTranslator($this->loader, 'cs');
        $this->laravelTranslator->setFallback('en');

        $this->translator = new Translator($this->laravelTranslator);
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataTranslatesValueFromNamespaceArrayProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'Čeká'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Vidí uživatele'];
    }

    #[DataProvider('dataTranslatesValueFromNamespaceArrayProvider')]
    public function testTranslatesValueFromNamespaceArray(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('cs', [
            TestExampleDottedBackedEnum::class => ['pending' => 'Čeká', 'users.view' => 'Vidí uživatele'],
        ]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataTranslatesValueInGivenLocaleProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'Pending'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Can view users'];
    }

    #[DataProvider('dataTranslatesValueInGivenLocaleProvider')]
    public function testTranslatesValueInGivenLocale(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('cs', [
            TestExampleDottedBackedEnum::class => ['pending' => 'Čeká', 'users.view' => 'Vidí uživatele'],
        ]);
        $this->addEnumsGroup('en', [
            TestExampleDottedBackedEnum::class => ['pending' => 'Pending', 'users.view' => 'Can view users'],
        ]);

        self::assertSame($expected, $this->translator->trans($enum, 'en'));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataUsesFallbackLocaleForValueMissingInCurrentLocaleProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'Pending'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Can view users'];
    }

    #[DataProvider('dataUsesFallbackLocaleForValueMissingInCurrentLocaleProvider')]
    public function testUsesFallbackLocaleForValueMissingInCurrentLocale(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.edit' => 'Upravuje uživatele']]);
        $this->addEnumsGroup('en', [
            TestExampleDottedBackedEnum::class => ['pending' => 'Pending', 'users.view' => 'Can view users'],
        ]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataUsesFallbackLocaleWhenCurrentLocaleHasNoTranslationFileProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'Pending'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Can view users'];
    }

    #[DataProvider('dataUsesFallbackLocaleWhenCurrentLocaleHasNoTranslationFileProvider')]
    public function testUsesFallbackLocaleWhenCurrentLocaleHasNoTranslationFile(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('en', [
            TestExampleDottedBackedEnum::class => ['pending' => 'Pending', 'users.view' => 'Can view users'],
        ]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataTranslatesValueInDottedTranslatorNamespaceProvider(): iterable
    {
        yield 'value without dot' => [TestExampleCustomNamespaceDottedBackedEnum::Pending, 'Čeká'];
        yield 'value with dot' => [TestExampleCustomNamespaceDottedBackedEnum::UsersView, 'Vidí uživatele'];
    }

    #[DataProvider('dataTranslatesValueInDottedTranslatorNamespaceProvider')]
    public function testTranslatesValueInDottedTranslatorNamespace(UnitEnum $enum, string $expected): void
    {
        $this->addGroup('cs', 'tests', [
            'enums' => ['permissions' => ['pending' => 'Čeká', 'users.view' => 'Vidí uživatele']],
        ]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataUsesFallbackLabelForValueMissingInAllLocalesProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'Pending'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Users.view'];
    }

    #[DataProvider('dataUsesFallbackLabelForValueMissingInAllLocalesProvider')]
    public function testUsesFallbackLabelForValueMissingInAllLocales(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.edit' => 'Upravuje uživatele']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.edit' => 'Can edit users']]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{UnitEnum, string, string}>
     */
    public static function dataIgnoresJsonTranslationWithFullKeyProvider(): iterable
    {
        yield 'value without dot' => [TestExampleDottedBackedEnum::Pending, 'pending', 'Pending'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'users.view', 'Users.view'];
    }

    #[TestDox('Ignores JSON translation with full key')]
    #[DataProvider('dataIgnoresJsonTranslationWithFullKeyProvider')]
    public function testIgnoresJsonTranslationWithFullKey(UnitEnum $enum, string $value, string $expected): void
    {
        $this->addJson('cs', ['enums.' . TestExampleDottedBackedEnum::class . '.' . $value => 'Z JSONu']);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    public function testIgnoresValueWithDotStoredAsNestedArray(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users' => ['view' => 'Vidí uživatele']]]);

        self::assertSame('Users.view', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    #[TestDox('Uses fallback locale for value with dot stored as nested array in current locale')]
    public function testUsesFallbackLocaleForValueWithDotStoredAsNestedArrayInCurrentLocale(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users' => ['view' => 'Vidí uživatele']]]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.view' => 'Can view users']]);

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    /**
     * @return iterable<string, array{UnitEnum, list<string>}>
     */
    public static function dataReportsOnlyReallyMissingKeyToMissingKeyHandlerProvider(): iterable
    {
        yield 'value without dot missing in all locales is reported once by its full key' => [
            TestExampleDottedBackedEnum::Pending,
            ['enums.' . TestExampleDottedBackedEnum::class . '.pending'],
        ];
        yield 'value with dot missing in all locales is reported once by its full key' => [
            TestExampleDottedBackedEnum::UsersEdit,
            ['enums.' . TestExampleDottedBackedEnum::class . '.users.edit'],
        ];
        yield 'value without any translator namespace is reported once by its full key' => [
            TestExampleCustomNamespaceDottedBackedEnum::UsersView,
            ['tests.enums.permissions.users.view'],
        ];
        yield 'value found in namespace array is not reported' => [
            TestExampleDottedBackedEnum::UsersView,
            [],
        ];
        yield 'value found in fallback namespace array is not reported' => [
            TestExampleDottedBackedEnum::UsersDelete,
            [],
        ];
    }

    /**
     * @param list<string> $expectedKeys
     */
    #[DataProvider('dataReportsOnlyReallyMissingKeyToMissingKeyHandlerProvider')]
    public function testReportsOnlyReallyMissingKeyToMissingKeyHandler(UnitEnum $enum, array $expectedKeys): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.delete' => 'Can delete users']]);

        $reportedKeys = $this->recordMissingKeys();

        $this->translator->trans($enum);

        self::assertSame($expectedKeys, $reportedKeys->getArrayCopy());
    }

    public function testUsesFallbackLocaleWithoutCurrentLocaleFileAndDoesNotReportMissingKey(): void
    {
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.view' => 'Can view users']]);

        $reportedKeys = $this->recordMissingKeys();

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
        self::assertSame([], $reportedKeys->getArrayCopy());
    }

    public function testUsesMissingKeyHandlerResultAsLabel(): void
    {
        $this->laravelTranslator->handleMissingKeysUsing(
            static fn (string $key): string => 'Missing: ' . $key,
        );

        $prefix = 'Missing: enums.' . TestExampleDottedBackedEnum::class;
        self::assertSame($prefix . '.pending', $this->translator->trans(TestExampleDottedBackedEnum::Pending));
        self::assertSame($prefix . '.users.edit', $this->translator->trans(TestExampleDottedBackedEnum::UsersEdit));
    }

    #[TestDox('Translates int-backed enum value from namespace array')]
    public function testTranslatesIntBackedEnumValueFromNamespaceArray(): void
    {
        $this->addEnumsGroup('cs', [TestExampleIntBackedEnum::class => [1 => 'Probíhá']]);

        self::assertSame('Probíhá', $this->translator->trans(TestExampleIntBackedEnum::InProgress));
    }

    #[TestDox('Reports missing int-backed enum value by its full key and uses name as fallback label')]
    public function testReportsMissingIntBackedEnumValueAndUsesNameAsFallbackLabel(): void
    {
        $this->addEnumsGroup('cs', [TestExampleIntBackedEnum::class => [2 => 'XML parser']]);

        $reportedKeys = $this->recordMissingKeys();

        self::assertSame('In Progress', $this->translator->trans(TestExampleIntBackedEnum::InProgress));
        self::assertSame(['enums.' . TestExampleIntBackedEnum::class . '.1'], $reportedKeys->getArrayCopy());
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataTranslatesValueFromTranslationsMappedFromCasesProvider(): iterable
    {
        yield 'string-backed enum' => [TestExampleDottedBackedEnum::Pending, 'Čeká'];
        yield 'value with dot' => [TestExampleDottedBackedEnum::UsersView, 'Vidí uživatele'];
        yield 'int-backed enum' => [TestExampleIntBackedEnum::XMLParser, 'XML parser'];
        yield 'pure enum' => [TestExampleSimpleEnum::InProgress, 'Probíhá'];
        yield 'custom translator namespace' => [TestExampleCustomNamespaceDottedBackedEnum::UsersView, 'Vidí uživatele'];
    }

    #[DataProvider('dataTranslatesValueFromTranslationsMappedFromCasesProvider')]
    public function testTranslatesValueFromTranslationsMappedFromCases(UnitEnum $enum, string $expected): void
    {
        $this->addEnumsGroup('cs', [
            TestExampleDottedBackedEnum::class => TranslationMap::fromCases(
                TestExampleDottedBackedEnum::class,
                fn (TestExampleDottedBackedEnum $case): string => match ($case) {
                    TestExampleDottedBackedEnum::UsersView => 'Vidí uživatele',
                    TestExampleDottedBackedEnum::UsersEdit => 'Upravuje uživatele',
                    TestExampleDottedBackedEnum::UsersDelete => 'Maže uživatele',
                    TestExampleDottedBackedEnum::Pending => 'Čeká',
                },
            ),
            TestExampleIntBackedEnum::class => TranslationMap::fromCases(
                TestExampleIntBackedEnum::class,
                fn (TestExampleIntBackedEnum $case): string => match ($case) {
                    TestExampleIntBackedEnum::InProgress => 'Probíhá',
                    TestExampleIntBackedEnum::XMLParser => 'XML parser',
                    TestExampleIntBackedEnum::STATUS_OPEN => 'Otevřeno',
                    TestExampleIntBackedEnum::in__progress => 'Stále probíhá',
                },
            ),
            TestExampleSimpleEnum::class => TranslationMap::fromCases(
                TestExampleSimpleEnum::class,
                fn (TestExampleSimpleEnum $case): string => match ($case) {
                    TestExampleSimpleEnum::InProgress => 'Probíhá',
                },
            ),
        ]);
        $this->addGroup('cs', 'tests', [
            'enums' => [
                'permissions' => TranslationMap::fromCases(
                    TestExampleCustomNamespaceDottedBackedEnum::class,
                    fn (TestExampleCustomNamespaceDottedBackedEnum $case): string => match ($case) {
                        TestExampleCustomNamespaceDottedBackedEnum::UsersView => 'Vidí uživatele',
                        TestExampleCustomNamespaceDottedBackedEnum::Pending => 'Čeká',
                    },
                ),
            ],
        ]);

        self::assertSame($expected, $this->translator->trans($enum));
    }

    /**
     * @return iterable<string, array{array<string, string>|null, array<string, string>, UnitEnum, list<string>}>
     */
    public static function dataAsksLaravelTranslatorOnlyForNeededLookupsProvider(): iterable
    {
        $namespace = 'tests.enums.permissions';

        yield 'value found in current locale' => [
            ['pending' => 'Čeká'],
            [],
            TestExampleCustomNamespaceDottedBackedEnum::Pending,
            ["has($namespace, cs)", "get($namespace, cs)"],
        ];
        yield 'value with dot found in current locale' => [
            ['users.view' => 'Vidí uživatele'],
            [],
            TestExampleCustomNamespaceDottedBackedEnum::UsersView,
            ["has($namespace, cs)", "get($namespace, cs)"],
        ];
        yield 'value found in fallback locale' => [
            ['users.view' => 'Vidí uživatele'],
            ['pending' => 'Pending'],
            TestExampleCustomNamespaceDottedBackedEnum::Pending,
            ["has($namespace, cs)", "get($namespace, cs)", "has($namespace, en)", "get($namespace, en)"],
        ];
        yield 'value found in fallback locale without current locale file' => [
            null,
            ['pending' => 'Pending'],
            TestExampleCustomNamespaceDottedBackedEnum::Pending,
            ["has($namespace, cs)", "has($namespace, en)", "get($namespace, en)"],
        ];
        yield 'value missing in all locales' => [
            ['users.view' => 'Vidí uživatele'],
            ['users.view' => 'Can view users'],
            TestExampleCustomNamespaceDottedBackedEnum::Pending,
            [
                "has($namespace, cs)",
                "get($namespace, cs)",
                "has($namespace, en)",
                "get($namespace, en)",
                "has($namespace.pending, cs)",
                "get($namespace.pending, cs)",
            ],
        ];
    }

    /**
     * @param array<string, string>|null $csMessages
     * @param array<string, string> $enMessages
     * @param list<string> $expectedCalls
     */
    #[TestDox('Asks Laravel translator only for needed lookups')]
    #[DataProvider('dataAsksLaravelTranslatorOnlyForNeededLookupsProvider')]
    public function testAsksLaravelTranslatorOnlyForNeededLookups(
        ?array $csMessages,
        array $enMessages,
        UnitEnum $enum,
        array $expectedCalls,
    ): void {
        if ($csMessages !== null) {
            $this->addGroup('cs', 'tests', ['enums' => ['permissions' => $csMessages]]);
        }
        $this->addGroup('en', 'tests', ['enums' => ['permissions' => $enMessages]]);

        $laravelTranslator = new class ($this->loader, 'cs') extends LaravelTranslator {
            /** @var list<string> */
            public array $calls = [];

            private bool $insideHas = false;

            /**
             * @param string $key
             * @param string|null $locale
             * @param bool $fallback
             */
            public function has($key, $locale = null, $fallback = true): bool
            {
                $this->calls[] = 'has(' . $key . ', ' . ($locale ?? $this->locale) . ')';
                $this->insideHas = true;

                try {
                    return parent::has($key, $locale, $fallback);
                } finally {
                    $this->insideHas = false;
                }
            }

            /**
             * @param string $key
             * @param array<string, mixed> $replace
             * @param string|null $locale
             * @param bool $fallback
             *
             * @return string|array<array-key, mixed>
             */
            public function get($key, array $replace = [], $locale = null, $fallback = true)
            {
                if (! $this->insideHas) {
                    $this->calls[] = 'get(' . $key . ', ' . ($locale ?? $this->locale) . ')';
                }

                return parent::get($key, $replace, $locale, $fallback);
            }
        };
        $laravelTranslator->setFallback('en');

        (new Translator($laravelTranslator))->trans($enum);

        self::assertSame($expectedCalls, $laravelTranslator->calls);
    }

    /**
     * @return \ArrayObject<int, string>
     */
    private function recordMissingKeys(): \ArrayObject
    {
        /** @var \ArrayObject<int, string> $reportedKeys */
        $reportedKeys = new \ArrayObject();

        $this->laravelTranslator->handleMissingKeysUsing(
            static function (string $key) use ($reportedKeys): null {
                $reportedKeys[] = $key;

                return null;
            },
        );

        return $reportedKeys;
    }

    /**
     * @param array<string, mixed> $messages
     */
    private function addEnumsGroup(string $locale, array $messages): void
    {
        $this->addGroup($locale, 'enums', $messages);
    }

    /**
     * @param array<string, mixed> $messages
     */
    private function addGroup(string $locale, string $group, array $messages): void
    {
        $this->loader->addMessages($locale, $group, $messages);
    }

    /**
     * @param array<string, string> $messages
     */
    private function addJson(string $locale, array $messages): void
    {
        $this->loader->addMessages($locale, '*', $messages, '*');
    }
}

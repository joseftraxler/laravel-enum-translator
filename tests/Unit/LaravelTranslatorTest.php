<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator as LaravelTranslator;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleCustomNamespaceDottedBackedEnum;
use Tests\Examples\TestExampleDottedBackedEnum;
use Tests\Examples\TestExampleSimpleBackedEnum;
use UnitEnum;

// Runs against the real Laravel translator, because its dot semantics,
// per-key fallback locale and JSON lookup cannot be faked faithfully.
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

    public function testTranslatesValueWithoutDot(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['pending' => 'Čeká']]);

        self::assertSame('Čeká', $this->translator->trans(TestExampleDottedBackedEnum::Pending));
    }

    #[TestDox('Uses fallback locale for value without dot missing in current locale')]
    public function testUsesFallbackLocaleForValueWithoutDotMissingInCurrentLocale(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['pending' => 'Pending']]);

        self::assertSame('Pending', $this->translator->trans(TestExampleDottedBackedEnum::Pending));
    }

    #[TestDox('Uses JSON translation for value without dot')]
    public function testUsesJsonTranslationForValueWithoutDot(): void
    {
        $this->addJson('cs', ['enums.' . TestExampleDottedBackedEnum::class . '.pending' => 'Čeká (JSON)']);

        self::assertSame('Čeká (JSON)', $this->translator->trans(TestExampleDottedBackedEnum::Pending));
    }

    #[TestDox('Translates value without dot in dotted translator namespace')]
    public function testTranslatesValueWithoutDotInDottedTranslatorNamespace(): void
    {
        $this->addGroup('cs', 'tests', ['enums' => ['permissions' => ['pending' => 'Čeká']]]);

        self::assertSame('Čeká', $this->translator->trans(TestExampleCustomNamespaceDottedBackedEnum::Pending));
    }

    public function testTranslatesValueWithDot(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);

        self::assertSame('Vidí uživatele', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    public function testTranslatesValueWithDotInGivenLocale(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.view' => 'Can view users']]);

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView, 'en'));
    }

    #[TestDox('Uses fallback locale for value with dot missing in current locale')]
    public function testUsesFallbackLocaleForValueWithDotMissingInCurrentLocale(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.edit' => 'Can edit users']]);

        self::assertSame('Can edit users', $this->translator->trans(TestExampleDottedBackedEnum::UsersEdit));
    }

    #[TestDox('Uses fallback locale for value with dot when current locale has no translation file')]
    public function testUsesFallbackLocaleForValueWithDotWithoutCurrentLocaleFile(): void
    {
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.view' => 'Can view users']]);

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    #[TestDox('Ignores JSON translation for value with dot')]
    public function testIgnoresJsonTranslationForValueWithDot(): void
    {
        $this->addJson('cs', ['enums.' . TestExampleDottedBackedEnum::class . '.users.view' => 'Vidí uživatele (JSON)']);

        self::assertSame('Users.view', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    #[TestDox('Translates value with dot in dotted translator namespace')]
    public function testTranslatesValueWithDotInDottedTranslatorNamespace(): void
    {
        $this->addGroup('cs', 'tests', ['enums' => ['permissions' => ['users.view' => 'Vidí uživatele']]]);

        self::assertSame(
            'Vidí uživatele',
            $this->translator->trans(TestExampleCustomNamespaceDottedBackedEnum::UsersView),
        );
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

    public function testUsesFallbackLabelForValueWithDotMissingInAllLocales(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['pending' => 'Čeká']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['pending' => 'Pending']]);

        self::assertSame('Users.view', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    /**
     * @return iterable<string, array{UnitEnum, list<string>}>
     */
    public static function dataReportsOnlyReallyMissingKeyToMissingKeyHandlerProvider(): iterable
    {
        yield 'value without dot missing in all locales is reported once' => [
            TestExampleDottedBackedEnum::Pending,
            ['enums.' . TestExampleDottedBackedEnum::class . '.pending'],
        ];
        yield 'value with dot missing in all locales is reported once by its full key' => [
            TestExampleDottedBackedEnum::UsersEdit,
            ['enums.' . TestExampleDottedBackedEnum::class . '.users.edit'],
        ];
        yield 'value with dot without any translator namespace is reported once by its full key' => [
            TestExampleCustomNamespaceDottedBackedEnum::UsersView,
            ['tests.enums.permissions.users.view'],
        ];
        yield 'value with dot found in namespace array is not reported' => [
            TestExampleDottedBackedEnum::UsersView,
            [],
        ];
        yield 'value with dot found in fallback namespace array is not reported' => [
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

        $reportedKeys = [];
        $this->laravelTranslator->handleMissingKeysUsing(
            static function (string $key) use (&$reportedKeys): null {
                $reportedKeys[] = $key;

                return null;
            },
        );

        $this->translator->trans($enum);

        self::assertSame($expectedKeys, $reportedKeys);
    }

    #[TestDox('Uses fallback locale for value with dot without current locale file and does not report it')]
    public function testUsesFallbackLocaleForValueWithDotWithoutCurrentLocaleFileAndDoesNotReportIt(): void
    {
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['users.view' => 'Can view users']]);

        $reportedKeys = [];
        $this->laravelTranslator->handleMissingKeysUsing(
            static function (string $key) use (&$reportedKeys): null {
                $reportedKeys[] = $key;

                return null;
            },
        );

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
        self::assertSame([], $reportedKeys);
    }

    #[TestDox('Uses missing key handler result for value with dot like for value without dot')]
    public function testUsesMissingKeyHandlerResultForValueWithDotLikeForValueWithoutDot(): void
    {
        $this->laravelTranslator->handleMissingKeysUsing(
            static fn (string $key): string => 'Missing: ' . $key,
        );

        $prefix = 'Missing: enums.' . TestExampleDottedBackedEnum::class;
        self::assertSame($prefix . '.pending', $this->translator->trans(TestExampleDottedBackedEnum::Pending));
        self::assertSame($prefix . '.users.edit', $this->translator->trans(TestExampleDottedBackedEnum::UsersEdit));
    }

    #[TestDox('Asks Laravel translator exactly once for value without dot')]
    public function testAsksLaravelTranslatorExactlyOnceForValueWithoutDot(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['pending' => 'Čeká']]);

        $laravelTranslator = new class ($this->loader, 'cs') extends LaravelTranslator {
            public int $getCalls = 0;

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
                $this->getCalls++;

                return parent::get($key, $replace, $locale, $fallback);
            }
        };
        $laravelTranslator->setFallback('en');
        $translator = new Translator($laravelTranslator);

        self::assertSame('Čeká', $translator->trans(TestExampleDottedBackedEnum::Pending));
        self::assertSame(1, $laravelTranslator->getCalls);

        self::assertSame('In progress', $translator->trans(TestExampleSimpleBackedEnum::InProgress));
        self::assertSame(2, $laravelTranslator->getCalls);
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

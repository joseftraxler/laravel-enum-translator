<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator as LaravelTranslator;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleCustomNamespaceDottedBackedEnum;
use Tests\Examples\TestExampleDottedBackedEnum;

// Runs against the real Laravel translator, because its dot semantics,
// per-key fallback locale and JSON lookup cannot be faked faithfully.
final class LaravelTranslatorTest extends TestCase
{
    private ArrayLoader $loader;
    private Translator $translator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loader = new ArrayLoader();

        $laravelTranslator = new LaravelTranslator($this->loader, 'cs');
        $laravelTranslator->setFallback('en');

        $this->translator = new Translator($laravelTranslator);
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

    #[TestDox('Uses JSON translation for value with dot')]
    public function testUsesJsonTranslationForValueWithDot(): void
    {
        $this->addJson('cs', ['enums.' . TestExampleDottedBackedEnum::class . '.users.view' => 'Vidí uživatele (JSON)']);

        self::assertSame('Vidí uživatele (JSON)', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    #[TestDox('Prefers JSON translation over translation file for value with dot')]
    public function testPrefersJsonTranslationOverTranslationFileForValueWithDot(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users.view' => 'Vidí uživatele']]);
        $this->addJson('cs', ['enums.' . TestExampleDottedBackedEnum::class . '.users.view' => 'Vidí uživatele (JSON)']);

        self::assertSame('Vidí uživatele (JSON)', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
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

    public function testStillTranslatesValueWithDotStoredAsNestedArray(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['users' => ['view' => 'Vidí uživatele']]]);

        self::assertSame('Vidí uživatele', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
    }

    public function testUsesFallbackLabelForValueWithDotMissingInAllLocales(): void
    {
        $this->addEnumsGroup('cs', [TestExampleDottedBackedEnum::class => ['pending' => 'Čeká']]);
        $this->addEnumsGroup('en', [TestExampleDottedBackedEnum::class => ['pending' => 'Pending']]);

        self::assertSame('Users.view', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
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

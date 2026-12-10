<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceEnum;
use Tests\Examples\TestExampleDottedBackedEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleSelectableIntBackedEnum;
use Tests\Examples\TestExampleSimpleBackedEnum;
use Tests\Examples\TestExampleSimpleEnum;
use Tests\Examples\TestExampleTranslatedBackedEnum;
use Tests\Examples\TestExampleTranslatedEnum;
use Tests\Stubs\FakeTranslator;

final class TranslatorTest extends TestCase
{
    private FakeTranslator $laravelTranslator;
    private Translator $translator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laravelTranslator = new FakeTranslator();
        $this->translator = new Translator($this->laravelTranslator);
    }

    public function testFormatsPureEnumNameAsFallbackLabel(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleSimpleEnum::InProgress));
    }

    public function testFormatsBackedEnumValueAsFallbackLabel(): void
    {
        self::assertSame('In progress', $this->translator->trans(TestExampleSimpleBackedEnum::InProgress));
    }

    public function testKeepsUppercasePureEnumNameUnchanged(): void
    {
        self::assertSame('PDF', $this->translator->trans(TestExampleEnum::PDF));
    }

    public function testKeepsUppercaseBackedEnumValueUnchanged(): void
    {
        self::assertSame('USA', $this->translator->trans(TestExampleBackedEnum::USA));
    }

    #[TestDox('Uses int-backed enum value as fallback label (current behaviour, see #8)')]
    public function testUsesIntBackedEnumValueAsFallbackLabel(): void
    {
        self::assertSame('1', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
    }

    public function testUsesAttributeLabelForPureEnum(): void
    {
        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
    }

    public function testUsesAttributeLabelForBackedEnum(): void
    {
        self::assertSame(
            'It\'s progressing...',
            $this->translator->trans(TestExampleTranslatedBackedEnum::InProgress),
        );
    }

    #[TestDox('transByAttribute() returns null when no attribute is defined')]
    public function testTransByAttributeReturnsNullWithoutAttribute(): void
    {
        self::assertNull($this->translator->transByAttribute(TestExampleEnum::InProgress));
    }

    #[TestDox('Uses Laravel translation for pure enum without attribute')]
    public function testUsesLaravelTranslationForPureEnumWithoutAttribute(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('Processing enum...', $this->translator->trans(TestExampleEnum::InProgress));
    }

    #[TestDox('Uses Laravel translation for backed enum without attribute')]
    public function testUsesLaravelTranslationForBackedEnumWithoutAttribute(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleBackedEnum::class . '.in_progress',
            'Processing backed enum...',
        );

        self::assertSame('Processing backed enum...', $this->translator->trans(TestExampleBackedEnum::InProgress));
    }

    #[TestDox('Builds translation key from int-backed enum value')]
    public function testBuildsTranslationKeyFromIntBackedEnumValue(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleSelectableIntBackedEnum::class . '.1',
            'Active',
        );

        self::assertSame('Active', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
    }

    #[TestDox('Uses attribute label before Laravel translator for pure enum')]
    public function testUsesAttributeLabelBeforeLaravelTranslatorForPureEnum(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleTranslatedEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
        self::assertSame([], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('Uses attribute label before Laravel translator for backed enum')]
    public function testUsesAttributeLabelBeforeLaravelTranslatorForBackedEnum(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleTranslatedBackedEnum::class . '.in_progress',
            'Processing backed enum...',
        );

        self::assertSame(
            'It\'s progressing...',
            $this->translator->trans(TestExampleTranslatedBackedEnum::InProgress),
        );
    }

    public function testUsesTranslatorNamespaceAttributeForPureEnum(): void
    {
        $this->laravelTranslator->addLine('tests.enums.values.InProgress', 'Value from namespace');

        self::assertSame('Value from namespace', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));
    }

    public function testUsesTranslatorNamespaceAttributeForBackedEnum(): void
    {
        $this->laravelTranslator->addLine('tests.enums.values.in_progress', 'Value from namespace');

        self::assertSame(
            'Value from namespace',
            $this->translator->trans(TestExampleCustomNamespaceBackedEnum::InProgress),
        );
    }

    public function testUsesFallbackLabelWhenKeyInTranslatorNamespaceIsMissing(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));
    }

    #[TestDox('transByTranslator() returns null when the translation key is missing')]
    public function testTransByTranslatorReturnsNullForMissingKey(): void
    {
        self::assertNull($this->translator->transByTranslator(TestExampleEnum::InProgress));
    }

    #[TestDox('Uses fallback label when Laravel translator returns non-string value')]
    public function testUsesFallbackLabelWhenLaravelTranslatorReturnsNonStringValue(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            ['nested' => 'group'],
        );

        self::assertSame('In Progress', $this->translator->trans(TestExampleEnum::InProgress));
    }

    #[TestDox('Looks up value with dot in namespace array of translator without fallback locale')]
    public function testLooksUpValueWithDotInNamespaceArrayOfTranslatorWithoutFallbackLocale(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleDottedBackedEnum::class,
            ['users.view' => 'Can view users'],
        );

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('Asks translator without fallback locale only for namespace array of missing value with dot')]
    public function testAsksTranslatorWithoutFallbackLocaleOnlyForNamespaceArrayOfMissingValueWithDot(): void
    {
        self::assertSame('Users.view', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('Passes null locale to Laravel translator by default')]
    public function testPassesNullLocaleToLaravelTranslatorByDefault(): void
    {
        $this->translator->trans(TestExampleEnum::InProgress);

        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('Passes given locale to Laravel translator')]
    public function testPassesGivenLocaleToLaravelTranslator(): void
    {
        $this->translator->trans(TestExampleEnum::InProgress, 'cs');

        self::assertSame(['cs'], $this->laravelTranslator->requestedLocales);
    }

    public function testTranslatesAccordingToGivenLocale(): void
    {
        $key = 'enums.' . TestExampleBackedEnum::class . '.in_progress';
        $this->laravelTranslator
            ->addLine($key, 'Running', 'en')
            ->addLine($key, 'Probíhá', 'cs');

        self::assertSame('Running', $this->translator->trans(TestExampleBackedEnum::InProgress));
        self::assertSame('Probíhá', $this->translator->trans(TestExampleBackedEnum::InProgress, 'cs'));
        // No line for 'de', so the human-readable fallback is used
        self::assertSame('In progress', $this->translator->trans(TestExampleBackedEnum::InProgress, 'de'));
    }
}

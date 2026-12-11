<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceEnum;
use Tests\Examples\TestExampleDeprecatedTransBackedEnum;
use Tests\Examples\TestExampleDeprecatedTransEnum;
use Tests\Examples\TestExampleDottedBackedEnum;
use Tests\Examples\TestExampleDoubleLabeledEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleSelectableIntBackedEnum;
use Tests\Examples\TestExampleSimpleBackedEnum;
use Tests\Examples\TestExampleSimpleEnum;
use Tests\Examples\TestExampleTranslatedBackedEnum;
use Tests\Examples\TestExampleTranslatedEnum;
use Tests\Stubs\FakeTranslator;
use UnitEnum;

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

    #[TestDox('Formats int-backed enum name as fallback label')]
    public function testFormatsIntBackedEnumNameAsFallbackLabel(): void
    {
        self::assertSame('Active', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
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

    #[TestDox('Uses label of deprecated Trans attribute for pure enum')]
    public function testUsesLabelOfDeprecatedTransAttributeForPureEnum(): void
    {
        self::assertSame('Legacy label', $this->translator->trans(TestExampleDeprecatedTransEnum::InProgress));
    }

    #[TestDox('Uses label of deprecated Trans attribute for backed enum')]
    public function testUsesLabelOfDeprecatedTransAttributeForBackedEnum(): void
    {
        self::assertSame('Legacy label', $this->translator->trans(TestExampleDeprecatedTransBackedEnum::InProgress));
    }

    #[TestDox('Deprecated Trans attribute is an instance of Label')]
    public function testDeprecatedTransAttributeIsInstanceOfLabel(): void
    {
        $ref = new \ReflectionEnumUnitCase(TestExampleDeprecatedTransEnum::InProgress, 'InProgress');
        $attributes = $ref->getAttributes(Label::class, \ReflectionAttribute::IS_INSTANCEOF);

        self::assertCount(1, $attributes);
        self::assertInstanceOf(Trans::class, $attributes[0]->newInstance());
        self::assertSame('Legacy label', $attributes[0]->newInstance()->label);
    }

    /**
     * @return iterable<string, array{UnitEnum, string}>
     */
    public static function dataUsesFirstAttributeWhenCaseHasBothLabelAndTransProvider(): iterable
    {
        yield 'Label before Trans' => [TestExampleDoubleLabeledEnum::LabelFirst, 'Label first'];
        yield 'Trans before Label' => [TestExampleDoubleLabeledEnum::TransFirst, 'Trans first'];
    }

    #[TestDox('Uses first attribute when case has both Label and Trans: $_dataName')]
    #[DataProvider('dataUsesFirstAttributeWhenCaseHasBothLabelAndTransProvider')]
    public function testUsesFirstAttributeWhenCaseHasBothLabelAndTrans(UnitEnum $enum, string $expected): void
    {
        self::assertSame($expected, $this->translator->trans($enum));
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
            'Aktivní',
        );

        self::assertSame('Aktivní', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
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

    #[TestDox('Uses label of deprecated Trans attribute before Laravel translator')]
    public function testUsesLabelOfDeprecatedTransAttributeBeforeLaravelTranslator(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleDeprecatedTransBackedEnum::class . '.in_progress',
            'Processing backed enum...',
        );

        self::assertSame('Legacy label', $this->translator->trans(TestExampleDeprecatedTransBackedEnum::InProgress));
        self::assertSame([], $this->laravelTranslator->requestedLocales);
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

    #[TestDox('Looks up value with dot in namespace array of translator without has() and getFallback()')]
    public function testLooksUpValueWithDotInNamespaceArrayOfTranslatorWithoutHasAndGetFallback(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleDottedBackedEnum::class,
            ['users.view' => 'Can view users'],
        );

        self::assertSame('Can view users', $this->translator->trans(TestExampleDottedBackedEnum::UsersView));
        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('Asks translator without has() and getFallback() only for namespace array of missing value')]
    public function testAsksTranslatorWithoutHasAndGetFallbackOnlyForNamespaceArrayOfMissingValue(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleEnum::InProgress));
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

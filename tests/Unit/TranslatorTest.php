<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceBackedEnum;
use Tests\Examples\TestExampleCustomNamespaceEnum;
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

    #[Test]
    public function formatsFallbackForUnitEnums(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleSimpleEnum::InProgress));
    }

    #[Test]
    public function formatsFallbackForBackedEnums(): void
    {
        self::assertSame('In progress', $this->translator->trans(TestExampleSimpleBackedEnum::InProgress));
    }

    #[Test]
    public function keepsUppercaseValuesUnchangedForUnitEnums(): void
    {
        self::assertSame('PDF', $this->translator->trans(TestExampleEnum::PDF));
    }

    #[Test]
    public function keepsUppercaseValuesUnchangedForBackedEnums(): void
    {
        self::assertSame('USA', $this->translator->trans(TestExampleBackedEnum::USA));
    }

    // Current behaviour: the fallback uses the numeric value (see #8)
    #[Test]
    public function usesTheValueAsFallbackForIntBackedEnums(): void
    {
        self::assertSame('1', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
    }

    #[Test]
    public function usesAttributeTranslationForUnitEnums(): void
    {
        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
    }

    #[Test]
    public function usesAttributeTranslationForBackedEnums(): void
    {
        self::assertSame(
            'It\'s progressing...',
            $this->translator->trans(TestExampleTranslatedBackedEnum::InProgress),
        );
    }

    #[Test]
    public function returnsNullFromTransByAttributeWhenNoAttributeIsDefined(): void
    {
        self::assertNull($this->translator->transByAttribute(TestExampleEnum::InProgress));
    }

    #[Test]
    public function usesTranslatorWhenNoAttributeIsDefinedForUnitEnums(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('Processing enum...', $this->translator->trans(TestExampleEnum::InProgress));
    }

    #[Test]
    public function usesTranslatorWhenNoAttributeIsDefinedForBackedEnums(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleBackedEnum::class . '.in_progress',
            'Processing backed enum...',
        );

        self::assertSame('Processing backed enum...', $this->translator->trans(TestExampleBackedEnum::InProgress));
    }

    #[Test]
    public function usesTheValueInTheTranslatorKeyForIntBackedEnums(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleSelectableIntBackedEnum::class . '.1',
            'Active',
        );

        self::assertSame('Active', $this->translator->trans(TestExampleSelectableIntBackedEnum::Active));
    }

    #[Test]
    public function prefersAttributeTranslationOverTranslatorForUnitEnums(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleTranslatedEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
        self::assertSame([], $this->laravelTranslator->requestedLocales);
    }

    #[Test]
    public function prefersAttributeTranslationOverTranslatorForBackedEnums(): void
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

    #[Test]
    public function usesNamespaceAttributeForUnitEnums(): void
    {
        $this->laravelTranslator->addLine('tests.enums.values.InProgress', 'Value from namespace');

        self::assertSame('Value from namespace', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));
    }

    #[Test]
    public function usesNamespaceAttributeForBackedEnums(): void
    {
        $this->laravelTranslator->addLine('tests.enums.values.in_progress', 'Value from namespace');

        self::assertSame(
            'Value from namespace',
            $this->translator->trans(TestExampleCustomNamespaceBackedEnum::InProgress),
        );
    }

    #[Test]
    public function fallsBackWhenNamespaceAttributeKeyIsMissing(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));
    }

    #[Test]
    public function returnsNullFromTransByTranslatorWhenTheKeyIsMissing(): void
    {
        self::assertNull($this->translator->transByTranslator(TestExampleEnum::InProgress));
    }

    #[Test]
    public function fallsBackWhenTranslatorReturnsANonStringValue(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            ['nested' => 'group'],
        );

        self::assertSame('In Progress', $this->translator->trans(TestExampleEnum::InProgress));
    }

    #[Test]
    public function passesNullLocaleToTheTranslatorByDefault(): void
    {
        $this->translator->trans(TestExampleEnum::InProgress);

        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[Test]
    public function passesTheGivenLocaleToTheTranslator(): void
    {
        $this->translator->trans(TestExampleEnum::InProgress, 'cs');

        self::assertSame(['cs'], $this->laravelTranslator->requestedLocales);
    }

    #[Test]
    public function translatesAccordingToTheGivenLocale(): void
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

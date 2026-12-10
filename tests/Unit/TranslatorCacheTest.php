<?php

declare(strict_types=1);

namespace Tests\Unit;

use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleCustomNamespaceEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleRelabeledEnum;
use Tests\Examples\TestExampleTranslatedEnum;
use Tests\Stubs\FakeTranslator;

// Documents that cached reflection lookups keep the results of repeated calls.
final class TranslatorCacheTest extends TestCase
{
    private FakeTranslator $laravelTranslator;
    private Translator $translator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laravelTranslator = new FakeTranslator();
        $this->translator = new Translator($this->laravelTranslator);
    }

    public function testReturnsSameAttributeLabelOnRepeatedCalls(): void
    {
        $first = $this->translator->trans(TestExampleTranslatedEnum::InProgress);
        $second = $this->translator->trans(TestExampleTranslatedEnum::InProgress);

        self::assertSame('It\'s progressing...', $first);
        self::assertSame($first, $second);
        self::assertSame([], $this->laravelTranslator->requestedLocales);
    }

    public function testKeepsAttributeLabelsOfSameCaseNameInDifferentEnumsApart(): void
    {
        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
        self::assertSame('Work in progress', $this->translator->trans(TestExampleRelabeledEnum::InProgress));
        self::assertSame('It\'s progressing...', $this->translator->trans(TestExampleTranslatedEnum::InProgress));
        self::assertSame('Work in progress', $this->translator->trans(TestExampleRelabeledEnum::InProgress));
    }

    public function testKeepsCaseWithoutAttributeApartFromLabeledCaseOfSameEnum(): void
    {
        self::assertSame('Work in progress', $this->translator->transByAttribute(TestExampleRelabeledEnum::InProgress));
        self::assertNull($this->translator->transByAttribute(TestExampleRelabeledEnum::Done));
        self::assertNull($this->translator->transByAttribute(TestExampleRelabeledEnum::Done));
        self::assertSame('Work in progress', $this->translator->transByAttribute(TestExampleRelabeledEnum::InProgress));
    }

    #[TestDox('Asks Laravel translator on every call for case without attribute')]
    public function testAsksLaravelTranslatorOnEveryCallForCaseWithoutAttribute(): void
    {
        self::assertNull($this->translator->transByAttribute(TestExampleEnum::InProgress));
        self::assertSame('In Progress', $this->translator->trans(TestExampleEnum::InProgress));

        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertNull($this->translator->transByAttribute(TestExampleEnum::InProgress));
        self::assertSame('Processing enum...', $this->translator->trans(TestExampleEnum::InProgress));
        self::assertSame([null, null], $this->laravelTranslator->requestedLocales);
    }

    public function testUsesTranslatorNamespaceAttributeOnRepeatedCalls(): void
    {
        self::assertSame('In Progress', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));

        $this->laravelTranslator
            ->addLine('tests.enums.values.InProgress', 'Value from namespace')
            ->addLine('tests.enums.values.InProgress', 'Hodnota z namespace', 'cs');

        self::assertSame('Value from namespace', $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress));
        self::assertSame(
            'Hodnota z namespace',
            $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress, 'cs'),
        );
    }

    public function testUsesDefaultNamespaceOnRepeatedCallsForEachEnum(): void
    {
        $this->laravelTranslator
            ->addLine('enums.' . TestExampleEnum::class . '.InProgress', 'Processing enum...')
            ->addLine('enums.' . TestExampleRelabeledEnum::class . '.Done', 'Finished');

        self::assertSame('Processing enum...', $this->translator->trans(TestExampleEnum::InProgress));
        self::assertSame('Finished', $this->translator->trans(TestExampleRelabeledEnum::Done));
        self::assertSame('Processing enum...', $this->translator->trans(TestExampleEnum::InProgress));
        self::assertSame('Finished', $this->translator->trans(TestExampleRelabeledEnum::Done));
    }
}

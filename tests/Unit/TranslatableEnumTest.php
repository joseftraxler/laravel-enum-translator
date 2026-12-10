<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Facade;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleSelectableBackedEnum;
use Tests\Examples\TestExampleSelectableEnum;
use Tests\Examples\TestExampleSelectableIntBackedEnum;
use Tests\Examples\TestExampleTranslatedBackedEnum;
use Tests\Examples\TestExampleTranslatedEnum;
use Tests\Stubs\FakeTranslator;

final class TranslatableEnumTest extends TestCase
{
    private FakeTranslator $laravelTranslator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laravelTranslator = new FakeTranslator();

        // The trait resolves the translator through the facade, so the facade root
        // only needs to provide the single service via ArrayAccess.
        Facade::clearResolvedInstances();
        // @phpstan-ignore argument.type
        Facade::setFacadeApplication([
            TranslatorContract::class => new Translator($this->laravelTranslator),
        ]);
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);

        parent::tearDown();
    }

    #[Test]
    public function formatsFallbackForUnitEnums(): void
    {
        self::assertSame('In Progress', TestExampleEnum::InProgress->trans());
    }

    #[Test]
    public function formatsFallbackForBackedEnums(): void
    {
        self::assertSame('In progress', TestExampleBackedEnum::InProgress->trans());
    }

    #[Test]
    public function usesAttributeTranslationForUnitEnums(): void
    {
        self::assertSame('It\'s progressing...', TestExampleTranslatedEnum::InProgress->trans());
    }

    #[Test]
    public function usesAttributeTranslationForBackedEnums(): void
    {
        self::assertSame('It\'s progressing...', TestExampleTranslatedBackedEnum::InProgress->trans());
    }

    #[Test]
    public function handlesEdgeCases(): void
    {
        self::assertSame('Camel Case Value', TestExampleEdgeCasesEnum::camelCaseValue->trans());
    }

    #[Test]
    public function usesTranslatorWhenNoAttributeIsDefined(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('Processing enum...', TestExampleEnum::InProgress->trans());
    }

    #[Test]
    public function passesTheLocaleToTheTranslator(): void
    {
        $key = 'enums.' . TestExampleBackedEnum::class . '.in_progress';
        $this->laravelTranslator->addLine($key, 'Probíhá', 'cs');

        self::assertSame('Probíhá', TestExampleBackedEnum::InProgress->trans('cs'));
        self::assertSame(['cs'], $this->laravelTranslator->requestedLocales);
    }

    #[Test]
    public function buildsSelectOptionsForPureEnumsKeyedByName(): void
    {
        self::assertSame(
            [
                'Active' => 'Active',
                'Inactive' => 'Inactive',
                'Pending' => 'Pending',
            ],
            TestExampleSelectableEnum::selectOptions(),
        );
    }

    // Numeric string values become integer array keys
    #[Test]
    public function buildsSelectOptionsForStringBackedEnumsKeyedByValue(): void
    {
        self::assertSame(
            [
                1 => '1',
                0 => '0',
                2 => '2',
            ],
            TestExampleSelectableBackedEnum::selectOptions(),
        );
    }

    #[Test]
    public function buildsSelectOptionsForStringBackedEnumsWithTranslations(): void
    {
        $this->laravelTranslator
            ->addLine('enums.' . TestExampleBackedEnum::class . '.in_progress', 'Processing')
            ->addLine('enums.' . TestExampleBackedEnum::class . '.USA', 'United States');

        self::assertSame(
            [
                'in_progress' => 'Processing',
                'USA' => 'United States',
                'XML_parser' => 'XML parser',
                'version2_beta' => 'Version2 beta',
            ],
            TestExampleBackedEnum::selectOptions(),
        );
    }

    // Current behaviour: the fallback uses the numeric value (see #8)
    #[Test]
    public function buildsSelectOptionsForIntBackedEnumsKeyedByValue(): void
    {
        self::assertSame(
            [
                1 => '1',
                0 => '0',
                2 => '2',
            ],
            TestExampleSelectableIntBackedEnum::selectOptions(),
        );
    }

    #[Test]
    public function buildsSelectOptionsForIntBackedEnumsWithTranslations(): void
    {
        $namespace = 'enums.' . TestExampleSelectableIntBackedEnum::class;
        $this->laravelTranslator
            ->addLine($namespace . '.1', 'Active')
            ->addLine($namespace . '.0', 'Inactive')
            ->addLine($namespace . '.2', 'Pending');

        self::assertSame(
            [
                1 => 'Active',
                0 => 'Inactive',
                2 => 'Pending',
            ],
            TestExampleSelectableIntBackedEnum::selectOptions(),
        );
    }

    #[Test]
    public function passesTheLocaleToTheTranslatorForSelectOptions(): void
    {
        $namespace = 'enums.' . TestExampleSelectableEnum::class;
        $this->laravelTranslator
            ->addLine($namespace . '.Active', 'Aktivní', 'cs')
            ->addLine($namespace . '.Inactive', 'Neaktivní', 'cs');

        self::assertSame(
            [
                'Active' => 'Aktivní',
                'Inactive' => 'Neaktivní',
                'Pending' => 'Pending',
            ],
            TestExampleSelectableEnum::selectOptions('cs'),
        );
        self::assertSame(['cs', 'cs', 'cs'], $this->laravelTranslator->requestedLocales);
    }

    #[Test]
    public function rendersTheTranslationAsHtml(): void
    {
        self::assertSame('It\'s progressing...', TestExampleTranslatedEnum::InProgress->toHtml());
    }

    #[Test]
    public function rendersHtmlInTheDefaultLocale(): void
    {
        TestExampleEnum::InProgress->toHtml();

        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    // Current behaviour: the output is not escaped (see #9)
    #[Test]
    public function rendersHtmlWithoutEscaping(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            '<b>Tom & Jerry</b>',
        );

        self::assertSame('<b>Tom & Jerry</b>', TestExampleEnum::InProgress->toHtml());
    }
}

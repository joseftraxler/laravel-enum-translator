<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Facade;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleHtmlableEnum;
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

    public function testTranslatesPureEnumWithFallbackLabel(): void
    {
        self::assertSame('In Progress', TestExampleEnum::InProgress->trans());
    }

    public function testTranslatesBackedEnumWithFallbackLabel(): void
    {
        self::assertSame('In progress', TestExampleBackedEnum::InProgress->trans());
    }

    public function testTranslatesPureEnumWithAttributeLabel(): void
    {
        self::assertSame('It\'s progressing...', TestExampleTranslatedEnum::InProgress->trans());
    }

    public function testTranslatesBackedEnumWithAttributeLabel(): void
    {
        self::assertSame('It\'s progressing...', TestExampleTranslatedBackedEnum::InProgress->trans());
    }

    #[TestDox('Translates camelCase name with fallback label')]
    public function testTranslatesCamelCaseNameWithFallbackLabel(): void
    {
        self::assertSame('Camel Case Value', TestExampleEdgeCasesEnum::camelCaseValue->trans());
    }

    #[TestDox('Translates with Laravel translator when no attribute is defined')]
    public function testTranslatesWithLaravelTranslatorWhenNoAttributeIsDefined(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Processing enum...',
        );

        self::assertSame('Processing enum...', TestExampleEnum::InProgress->trans());
    }

    #[TestDox('Passes locale to Laravel translator')]
    public function testPassesLocaleToLaravelTranslator(): void
    {
        $key = 'enums.' . TestExampleBackedEnum::class . '.in_progress';
        $this->laravelTranslator->addLine($key, 'Probíhá', 'cs');

        self::assertSame('Probíhá', TestExampleBackedEnum::InProgress->trans('cs'));
        self::assertSame(['cs'], $this->laravelTranslator->requestedLocales);
    }

    public function testSelectOptionsOfPureEnumAreKeyedByName(): void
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

    #[TestDox('Select options of string-backed enum are keyed by value (numeric strings become int keys)')]
    public function testSelectOptionsOfStringBackedEnumAreKeyedByValue(): void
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

    #[TestDox('Select options of string-backed enum use Laravel translations')]
    public function testSelectOptionsOfStringBackedEnumUseLaravelTranslations(): void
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

    #[TestDox('Select options of int-backed enum are keyed by value and labelled with it (current behaviour, see #8)')]
    public function testSelectOptionsOfIntBackedEnumAreKeyedByValue(): void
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

    #[TestDox('Select options of int-backed enum use Laravel translations')]
    public function testSelectOptionsOfIntBackedEnumUseLaravelTranslations(): void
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

    #[TestDox('Select options pass locale to Laravel translator')]
    public function testSelectOptionsPassLocaleToLaravelTranslator(): void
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

    #[TestDox('toHtml() returns translated label')]
    public function testToHtmlReturnsTranslatedLabel(): void
    {
        self::assertSame('It&#039;s progressing...', TestExampleTranslatedEnum::InProgress->toHtml());
    }

    #[TestDox('toHtml() uses default locale')]
    public function testToHtmlUsesDefaultLocale(): void
    {
        TestExampleEnum::InProgress->toHtml();

        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }

    #[TestDox('toHtml() escapes label')]
    public function testToHtmlEscapesLabel(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            '<b>Tom & Jerry</b> "quoted" \'single\'',
        );

        self::assertSame(
            '&lt;b&gt;Tom &amp; Jerry&lt;/b&gt; &quot;quoted&quot; &#039;single&#039;',
            TestExampleEnum::InProgress->toHtml(),
        );
    }

    #[TestDox('toHtml() escapes already encoded entities in label again')]
    public function testToHtmlEscapesAlreadyEncodedEntitiesInLabelAgain(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleEnum::class . '.InProgress',
            'Tom &amp; Jerry',
        );

        self::assertSame('Tom &amp;amp; Jerry', TestExampleEnum::InProgress->toHtml());
    }

    #[TestDox('e() escapes label of Htmlable enum exactly once')]
    public function testEEscapesLabelOfHtmlableEnumExactlyOnce(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleHtmlableEnum::class . '.InProgress',
            '<b>Tom & Jerry</b>',
        );

        self::assertSame('&lt;b&gt;Tom &amp; Jerry&lt;/b&gt;', e(TestExampleHtmlableEnum::InProgress));
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\Integrations\Filament;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\Facade;
use JosefTraxler\LaravelEnumTranslator\Facades\Translator as TranslatorFacade;
use JosefTraxler\LaravelEnumTranslator\Translator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Examples\TestExampleLabeledBackedEnum;
use Tests\Examples\TestExampleLabeledEnum;
use Tests\Stubs\FakeTranslator;

final class TranslatableEnumWithLabelTest extends TestCase
{
    private FakeTranslator $laravelTranslator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laravelTranslator = new FakeTranslator();

        // The trait resolves the translator through the facade, a swapped instance needs no application.
        Facade::clearResolvedInstances();
        TranslatorFacade::swap(new Translator($this->laravelTranslator));
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();

        parent::tearDown();
    }

    /**
     * @return iterable<string, array{HasLabel, string}>
     */
    public static function dataGetLabelReturnsTranslatedLabelProvider(): iterable
    {
        yield 'attribute label of pure enum' => [TestExampleLabeledEnum::InProgress, 'It\'s progressing...'];
        yield 'attribute label of backed enum' => [TestExampleLabeledBackedEnum::InProgress, 'It\'s progressing...'];
        yield 'fallback label of pure enum' => [TestExampleLabeledEnum::WaitingForApproval, 'Waiting For Approval'];
        yield 'fallback label of backed enum' => [TestExampleLabeledBackedEnum::WaitingForApproval, 'Waiting for approval'];
    }

    #[TestDox('getLabel() returns translated label: $_dataName')]
    #[DataProvider('dataGetLabelReturnsTranslatedLabelProvider')]
    public function testGetLabelReturnsTranslatedLabel(HasLabel $enum, string $expected): void
    {
        self::assertSame($expected, $enum->getLabel());
    }

    #[TestDox('getLabel() returns the same label as trans()')]
    public function testGetLabelReturnsTheSameLabelAsTrans(): void
    {
        foreach ([...TestExampleLabeledEnum::cases(), ...TestExampleLabeledBackedEnum::cases()] as $case) {
            self::assertSame($case->trans(), $case->getLabel());
        }
    }

    #[TestDox('getLabel() uses Laravel translator')]
    public function testGetLabelUsesLaravelTranslator(): void
    {
        $this->laravelTranslator->addLine(
            'enums.' . TestExampleLabeledBackedEnum::class . '.waiting_for_approval',
            'Awaiting approval',
        );

        self::assertSame('Awaiting approval', TestExampleLabeledBackedEnum::WaitingForApproval->getLabel());
    }

    #[TestDox('getLabel() uses default locale')]
    public function testGetLabelUsesDefaultLocale(): void
    {
        TestExampleLabeledEnum::WaitingForApproval->getLabel();

        self::assertSame([null], $this->laravelTranslator->requestedLocales);
    }
}

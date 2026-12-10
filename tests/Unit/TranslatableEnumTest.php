<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Facade;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Examples\TestExampleSelectableBackedEnum;
use Tests\Examples\TestExampleSelectableEnum;
use Tests\Examples\TestExampleSelectableIntBackedEnum;
use Tests\Examples\TestExampleTranslatedBackedEnum;
use Tests\Examples\TestExampleTranslatedEnum;
use Tests\Stubs\FakeTranslator;

// The trait resolves the translator through the facade, so the facade root
// only needs to provide the single service via ArrayAccess.
beforeEach(function () {
    $this->laravelTranslator = new FakeTranslator();

    Facade::clearResolvedInstances();
    Facade::setFacadeApplication([
        TranslatorContract::class => new Translator($this->laravelTranslator),
    ]);
});

afterEach(function () {
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication(null);
});

it('formats fallback for unit enums')
    ->expect(fn () => TestExampleEnum::InProgress->trans())
    ->toBe('In Progress');

it('formats fallback for backed enums')
    ->expect(fn () => TestExampleBackedEnum::InProgress->trans())
    ->toBe('In progress');

it('uses attribute translation for unit enums')
    ->expect(fn () => TestExampleTranslatedEnum::InProgress->trans())
    ->toBe('It\'s progressing...');

it('uses attribute translation for backed enums')
    ->expect(fn () => TestExampleTranslatedBackedEnum::InProgress->trans())
    ->toBe('It\'s progressing...');

it('handles edge cases')
    ->expect(fn () => TestExampleEdgeCasesEnum::camelCaseValue->trans())
    ->toBe('Camel Case Value');

it('uses translator when no attribute is defined', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleEnum::class . '.InProgress',
        'Processing enum...',
    );

    expect(TestExampleEnum::InProgress->trans())->toBe('Processing enum...');
});

it('passes the locale to the translator', function () {
    $key = 'enums.' . TestExampleBackedEnum::class . '.in_progress';
    $this->laravelTranslator->addLine($key, 'Probíhá', 'cs');

    expect(TestExampleBackedEnum::InProgress->trans('cs'))
        ->toBe('Probíhá')
        ->and($this->laravelTranslator->requestedLocales)
        ->toBe(['cs']);
});

it('builds select options for pure enums keyed by name')
    ->expect(fn () => TestExampleSelectableEnum::selectOptions())
    ->toBe([
        'Active' => 'Active',
        'Inactive' => 'Inactive',
        'Pending' => 'Pending',
    ]);

// Numeric string values become integer array keys
it('builds select options for string-backed enums keyed by value')
    ->expect(fn () => TestExampleSelectableBackedEnum::selectOptions())
    ->toBe([
        1 => '1',
        0 => '0',
        2 => '2',
    ]);

it('builds select options for string-backed enums with translations', function () {
    $this->laravelTranslator
        ->addLine('enums.' . TestExampleBackedEnum::class . '.in_progress', 'Processing')
        ->addLine('enums.' . TestExampleBackedEnum::class . '.USA', 'United States');

    expect(TestExampleBackedEnum::selectOptions())->toBe([
        'in_progress' => 'Processing',
        'USA' => 'United States',
        'XML_parser' => 'XML parser',
        'version2_beta' => 'Version2 beta',
    ]);
});

// Current behaviour: the fallback uses the numeric value (see #8)
it('builds select options for int-backed enums keyed by value')
    ->expect(fn () => TestExampleSelectableIntBackedEnum::selectOptions())
    ->toBe([
        1 => '1',
        0 => '0',
        2 => '2',
    ]);

it('builds select options for int-backed enums with translations', function () {
    $namespace = 'enums.' . TestExampleSelectableIntBackedEnum::class;
    $this->laravelTranslator
        ->addLine($namespace . '.1', 'Active')
        ->addLine($namespace . '.0', 'Inactive')
        ->addLine($namespace . '.2', 'Pending');

    expect(TestExampleSelectableIntBackedEnum::selectOptions())->toBe([
        1 => 'Active',
        0 => 'Inactive',
        2 => 'Pending',
    ]);
});

it('passes the locale to the translator for select options', function () {
    $namespace = 'enums.' . TestExampleSelectableEnum::class;
    $this->laravelTranslator
        ->addLine($namespace . '.Active', 'Aktivní', 'cs')
        ->addLine($namespace . '.Inactive', 'Neaktivní', 'cs');

    expect(TestExampleSelectableEnum::selectOptions('cs'))
        ->toBe([
            'Active' => 'Aktivní',
            'Inactive' => 'Neaktivní',
            'Pending' => 'Pending',
        ])
        ->and($this->laravelTranslator->requestedLocales)
        ->toBe(['cs', 'cs', 'cs']);
});

it('renders the translation as html')
    ->expect(fn () => TestExampleTranslatedEnum::InProgress->toHtml())
    ->toBe('It\'s progressing...');

it('renders html in the default locale', function () {
    TestExampleEnum::InProgress->toHtml();

    expect($this->laravelTranslator->requestedLocales)->toBe([null]);
});

// Current behaviour: the output is not escaped (see #9)
it('renders html without escaping', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleEnum::class . '.InProgress',
        '<b>Tom & Jerry</b>',
    );

    expect(TestExampleEnum::InProgress->toHtml())->toBe('<b>Tom & Jerry</b>');
});

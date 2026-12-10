<?php

declare(strict_types=1);

use JosefTraxler\LaravelEnumTranslator\Translator;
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

beforeEach(function () {
    $this->laravelTranslator = new FakeTranslator();
    $this->translator = new Translator($this->laravelTranslator);
});

it('formats fallback for unit enums')
    ->expect(fn () => $this->translator->trans(TestExampleSimpleEnum::InProgress))
    ->toBe('In Progress');

it('formats fallback for backed enums')
    ->expect(fn () => $this->translator->trans(TestExampleSimpleBackedEnum::InProgress))
    ->toBe('In progress');

it('keeps uppercase values unchanged for unit enums')
    ->expect(fn () => $this->translator->trans(TestExampleEnum::PDF))
    ->toBe('PDF');

it('keeps uppercase values unchanged for backed enums')
    ->expect(fn () => $this->translator->trans(TestExampleBackedEnum::USA))
    ->toBe('USA');

// Current behaviour: the fallback uses the numeric value (see #8)
it('uses the value as fallback for int-backed enums')
    ->expect(fn () => $this->translator->trans(TestExampleSelectableIntBackedEnum::Active))
    ->toBe('1');

it('uses attribute translation for unit enums')
    ->expect(fn () => $this->translator->trans(TestExampleTranslatedEnum::InProgress))
    ->toBe('It\'s progressing...');

it('uses attribute translation for backed enums')
    ->expect(fn () => $this->translator->trans(TestExampleTranslatedBackedEnum::InProgress))
    ->toBe('It\'s progressing...');

it('returns null from transByAttribute when no attribute is defined')
    ->expect(fn () => $this->translator->transByAttribute(TestExampleEnum::InProgress))
    ->toBeNull();

it('uses translator when no attribute is defined for unit enums', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleEnum::class . '.InProgress',
        'Processing enum...',
    );

    expect($this->translator->trans(TestExampleEnum::InProgress))
        ->toBe('Processing enum...');
});

it('uses translator when no attribute is defined for backed enums', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleBackedEnum::class . '.in_progress',
        'Processing backed enum...',
    );

    expect($this->translator->trans(TestExampleBackedEnum::InProgress))
        ->toBe('Processing backed enum...');
});

it('uses the value in the translator key for int-backed enums', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleSelectableIntBackedEnum::class . '.1',
        'Active',
    );

    expect($this->translator->trans(TestExampleSelectableIntBackedEnum::Active))
        ->toBe('Active');
});

it('prefers attribute translation over translator for unit enums', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleTranslatedEnum::class . '.InProgress',
        'Processing enum...',
    );

    expect($this->translator->trans(TestExampleTranslatedEnum::InProgress))
        ->toBe('It\'s progressing...')
        ->and($this->laravelTranslator->requestedLocales)
        ->toBe([]);
});

it('prefers attribute translation over translator for backed enums', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleTranslatedBackedEnum::class . '.in_progress',
        'Processing backed enum...',
    );

    expect($this->translator->trans(TestExampleTranslatedBackedEnum::InProgress))
        ->toBe('It\'s progressing...');
});

it('uses namespace attribute for unit enums', function () {
    $this->laravelTranslator->addLine('tests.enums.values.InProgress', 'Value from namespace');

    expect($this->translator->trans(TestExampleCustomNamespaceEnum::InProgress))
        ->toBe('Value from namespace');
});

it('uses namespace attribute for backed enums', function () {
    $this->laravelTranslator->addLine('tests.enums.values.in_progress', 'Value from namespace');

    expect($this->translator->trans(TestExampleCustomNamespaceBackedEnum::InProgress))
        ->toBe('Value from namespace');
});

it('falls back when namespace attribute key is missing')
    ->expect(fn () => $this->translator->trans(TestExampleCustomNamespaceEnum::InProgress))
    ->toBe('In Progress');

it('returns null from transByTranslator when the key is missing')
    ->expect(fn () => $this->translator->transByTranslator(TestExampleEnum::InProgress))
    ->toBeNull();

it('falls back when translator returns a non-string value', function () {
    $this->laravelTranslator->addLine(
        'enums.' . TestExampleEnum::class . '.InProgress',
        ['nested' => 'group'],
    );

    expect($this->translator->trans(TestExampleEnum::InProgress))
        ->toBe('In Progress');
});

it('passes null locale to the translator by default', function () {
    $this->translator->trans(TestExampleEnum::InProgress);

    expect($this->laravelTranslator->requestedLocales)->toBe([null]);
});

it('passes the given locale to the translator', function () {
    $this->translator->trans(TestExampleEnum::InProgress, 'cs');

    expect($this->laravelTranslator->requestedLocales)->toBe(['cs']);
});

it('translates according to the given locale', function () {
    $key = 'enums.' . TestExampleBackedEnum::class . '.in_progress';
    $this->laravelTranslator
        ->addLine($key, 'Running', 'en')
        ->addLine($key, 'Probíhá', 'cs');

    expect($this->translator->trans(TestExampleBackedEnum::InProgress))
        ->toBe('Running')
        ->and($this->translator->trans(TestExampleBackedEnum::InProgress, 'cs'))
        ->toBe('Probíhá')
        // No line for 'de', so the human-readable fallback is used
        ->and($this->translator->trans(TestExampleBackedEnum::InProgress, 'de'))
        ->toBe('In progress');
});

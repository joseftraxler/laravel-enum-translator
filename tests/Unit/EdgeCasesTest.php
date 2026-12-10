<?php

declare(strict_types=1);

use JosefTraxler\LaravelEnumTranslator\Translator;
use Tests\Examples\TestExampleBackedEnum;
use Tests\Examples\TestExampleEdgeCasesBackedEnum;
use Tests\Examples\TestExampleEdgeCasesEnum;
use Tests\Examples\TestExampleEnum;
use Tests\Stubs\FakeTranslator;

// Documents the current fallback behaviour for unusual enum values.
// Known deviations from the intended behaviour are tracked in #4, #6 and #7.

beforeEach(function () {
    $this->translator = new Translator(new FakeTranslator());
});

it('formats fallback for unit enum edge cases', function (UnitEnum $enum, string $expected) {
    expect($this->translator->trans($enum))->toBe($expected);
})->with([
    'consecutive uppercase letters (#6)' => [TestExampleEnum::XMLParser, 'XMLParser'],
    'numbers mixed with text' => [TestExampleEnum::Version2Beta, 'Version2 Beta'],
    'trailing uppercase word' => [TestExampleEdgeCasesEnum::ConsecutiveUPPERCASE, 'Consecutive UPPERCASE'],
    'camelCase' => [TestExampleEdgeCasesEnum::camelCaseValue, 'Camel Case Value'],
    'snake_case' => [TestExampleEdgeCasesEnum::snake_case_value, 'Snake case value'],
    'mixed case with underscore (#7)' => [TestExampleEdgeCasesEnum::MixedCase_WithUnderscore, 'Mixed Case  With Underscore'],
    'digit inside word' => [TestExampleEdgeCasesEnum::Number2WithDigits, 'Number2 With Digits'],
]);

it('formats fallback for backed enum edge cases', function (UnitEnum $enum, string $expected) {
    expect($this->translator->trans($enum))->toBe($expected);
})->with([
    'uppercase acronym with underscore' => [TestExampleBackedEnum::XMLParser, 'XML parser'],
    'numbers mixed with text' => [TestExampleBackedEnum::Version2Beta, 'Version2 beta'],
    'uppercase with underscore (#4)' => [TestExampleEdgeCasesBackedEnum::ConsecutiveUPPERCASE, 'CONSECUTIVE_UPPERCASE'],
    'snake_case value' => [TestExampleEdgeCasesBackedEnum::camelCaseValue, 'Camel case value'],
    'snake_case value of snake_case case' => [TestExampleEdgeCasesBackedEnum::snake_case_value, 'Snake case value'],
    'snake_case value of mixed case' => [TestExampleEdgeCasesBackedEnum::MixedCase_WithUnderscore, 'Mixed case with underscore'],
    'standalone digit' => [TestExampleEdgeCasesBackedEnum::Number2WithDigits, 'Number 2 with digits'],
]);

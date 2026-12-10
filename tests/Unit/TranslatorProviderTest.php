<?php

declare(strict_types=1);

use Illuminate\Contracts\Foundation\Application;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use JosefTraxler\LaravelEnumTranslator\TranslatorProvider;
use Tests\Stubs\FakeTranslator;

it('registers the translator contract as a singleton resolving the translator', function () {
    $translator = new Translator(new FakeTranslator());
    $factory = null;

    $app = $this->createMock(Application::class);
    $app->expects($this->once())
        ->method('singleton')
        ->with(TranslatorContract::class, $this->isInstanceOf(Closure::class))
        ->willReturnCallback(function (string $abstract, Closure $concrete) use (&$factory) {
            $factory = $concrete;
        });
    $app->expects($this->once())
        ->method('make')
        ->with(Translator::class)
        ->willReturn($translator);

    (new TranslatorProvider($app))->register();

    expect($factory)->toBeInstanceOf(Closure::class)
        ->and($factory())->toBe($translator);
});

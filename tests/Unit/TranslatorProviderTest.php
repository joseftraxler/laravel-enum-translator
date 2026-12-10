<?php

declare(strict_types=1);

namespace Tests\Unit;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use JosefTraxler\LaravelEnumTranslator\TranslatorProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\Stubs\FakeTranslator;

final class TranslatorProviderTest extends TestCase
{
    #[Test]
    public function registersTheTranslatorContractAsASingletonResolvingTheTranslator(): void
    {
        $translator = new Translator(new FakeTranslator());
        $factory = null;

        $app = $this->createMock(Application::class);
        $app->expects($this->once())
            ->method('singleton')
            ->with(TranslatorContract::class, $this->isInstanceOf(Closure::class))
            ->willReturnCallback(function (string $abstract, Closure $concrete) use (&$factory): void {
                $factory = $concrete;
            });
        $app->expects($this->once())
            ->method('make')
            ->with(Translator::class)
            ->willReturn($translator);

        (new TranslatorProvider($app))->register();

        self::assertInstanceOf(Closure::class, $factory);
        self::assertSame($translator, $factory());
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Contracts\Foundation\Application;
use JosefTraxler\LaravelEnumTranslator\Contracts\Translator as TranslatorContract;
use JosefTraxler\LaravelEnumTranslator\Translator;
use JosefTraxler\LaravelEnumTranslator\TranslatorProvider;
use PHPUnit\Framework\TestCase;

final class TranslatorProviderTest extends TestCase
{
    public function testRegistersTranslatorContractAsSingletonBoundToTranslatorClass(): void
    {
        $app = $this->createMock(Application::class);
        $app->expects($this->once())
            ->method('singleton')
            ->with(TranslatorContract::class, Translator::class);

        (new TranslatorProvider($app))->register();
    }
}

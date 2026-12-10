<?php

declare (strict_types=1);

namespace Tests\Examples;

use Illuminate\Contracts\Support\Htmlable;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum TestExampleHtmlableEnum implements Htmlable
{
    use TranslatableEnum;

    case InProgress;
}

<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum TestExampleDeprecatedTransEnum
{
    #[Trans('Legacy label')]
    case InProgress;
}

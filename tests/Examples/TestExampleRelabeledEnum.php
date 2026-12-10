<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum TestExampleRelabeledEnum
{
    #[Trans('Work in progress')]
    case InProgress;
    case Done;
}

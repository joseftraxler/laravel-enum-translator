<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Label;

enum TestExampleRelabeledEnum
{
    #[Label('Work in progress')]
    case InProgress;
    case Done;
}

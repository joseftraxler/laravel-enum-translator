<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum TestExampleDeprecatedTransBackedEnum: string
{
    #[Trans('Legacy label')]
    case InProgress = 'in_progress';
}

<?php

declare (strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum TestExampleTranslatedBackedEnum: string
{
    use TranslatableEnum;
    #[Label('It\'s progressing...')]
    case InProgress = 'in_progress';
}

<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;

enum TestExampleDoubleLabeledEnum
{
    #[Label('Label first')]
    #[Trans('Trans second')]
    case LabelFirst;

    #[Trans('Trans first')]
    #[Label('Label second')]
    case TransFirst;
}

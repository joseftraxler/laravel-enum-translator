<?php

declare(strict_types=1);

namespace Tests\Examples;

use Filament\Support\Contracts\HasLabel;
use JosefTraxler\LaravelEnumTranslator\Attributes\Label;
use JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel;

enum TestExampleLabeledEnum implements HasLabel
{
    use TranslatableEnumWithLabel;

    #[Label('It\'s progressing...')]
    case InProgress;
    case WaitingForApproval;
}

<?php

declare(strict_types=1);

namespace Tests\Examples;

use Filament\Support\Contracts\HasLabel;
use JosefTraxler\LaravelEnumTranslator\Attributes\Trans;
use JosefTraxler\LaravelEnumTranslator\Integrations\Filament\TranslatableEnumWithLabel;

enum TestExampleLabeledBackedEnum: string implements HasLabel
{
    use TranslatableEnumWithLabel;

    #[Trans('It\'s progressing...')]
    case InProgress = 'in_progress';
    case WaitingForApproval = 'waiting_for_approval';
}

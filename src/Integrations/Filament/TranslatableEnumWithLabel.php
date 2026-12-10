<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelEnumTranslator\Integrations\Filament;

use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

/**
 * TranslatableEnum with the label of Filament (HasLabel), the translated label in the current locale,
 * so that the enum can be given to Filament (e.g. `Select::options()`) as it is.
 *
 * @phpstan-require-implements \Filament\Support\Contracts\HasLabel
 */
trait TranslatableEnumWithLabel
{
    use TranslatableEnum;

    public function getLabel(): string
    {
        return $this->trans();
    }
}

<?php

declare(strict_types=1);

namespace Filament\Support\Contracts;

use Illuminate\Contracts\Support\Htmlable;

/**
 * The interface of Filament 5 (filament/support) as it is, Filament is not a dependency of the package (it requires
 * ext-intl and a whole Laravel application), so the tests and PHPStan know it from this stub autoloaded in development.
 */
interface HasLabel
{
    public function getLabel(): string | Htmlable | null;
}

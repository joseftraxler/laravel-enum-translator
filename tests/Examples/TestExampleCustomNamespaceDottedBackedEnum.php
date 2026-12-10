<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\Attributes\TranslatorNamespace;

#[TranslatorNamespace('tests.enums.permissions')]
enum TestExampleCustomNamespaceDottedBackedEnum: string
{
    case UsersView = 'users.view';
    case Pending = 'pending';
}

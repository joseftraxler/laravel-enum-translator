<?php

declare(strict_types=1);

namespace Tests\Examples;

enum TestExampleDottedBackedEnum: string
{
    case UsersView = 'users.view';
    case UsersEdit = 'users.edit';
    case UsersDelete = 'users.delete';
    case Pending = 'pending';
}

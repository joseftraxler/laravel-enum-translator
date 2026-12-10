<?php

declare(strict_types=1);

namespace Tests\Examples;

enum TestExampleIntBackedEnum: int
{
    case InProgress = 1;
    case XMLParser = 2;
    case STATUS_OPEN = 3;
    case in__progress = 4;
}

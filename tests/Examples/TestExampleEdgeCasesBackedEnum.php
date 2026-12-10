<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum TestExampleEdgeCasesBackedEnum: string
{
    use TranslatableEnum;

    case ConsecutiveUPPERCASE = 'CONSECUTIVE_UPPERCASE';
    case camelCaseValue = 'camel_case_value';
    case snake_case_value = 'snake_case_value';
    case MixedCase_WithUnderscore = 'mixed_case_with_underscore';
    case Number2WithDigits = 'number_2_with_digits';
    case StatusOpen = 'STATUS_OPEN';
    case StatusOpenDashed = 'STATUS-OPEN';
    case Underscore = '_';
    case StatusOpenDoubleUnderscore = 'STATUS__OPEN';
    case StatusOpenUnderscoreDash = 'STATUS_-OPEN';
    case InProgressDoubleUnderscore = 'in__progress';
    case InProgressDashUnderscore = 'in-_progress';
    case LowerUpper = 'a_B';
    case MixedCaseWithUnderscore = 'mixedCase_WithUnderscore';
    case DoubleUnderscore = '__';
    case AcronymFollowedByWord = 'XMLParser';
    case AcronymInMiddle = 'getHTTPResponse';
    case AcronymBeforeUnderscore = 'fooBAR_baz';
    case Diacritics = 'ÚčetníDoklad';
    case PluralAcronym = 'UserIDs';
    case PluralAcronymBeforeUnderscore = 'PDFs_export';
    case AcronymFollowedByWordStartingWithS = 'XMLSchema';
}

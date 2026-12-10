<?php

declare(strict_types=1);

namespace Tests\Examples;

use JosefTraxler\LaravelEnumTranslator\TranslatableEnum;

enum TestExampleEdgeCasesEnum
{
    use TranslatableEnum;

    case ConsecutiveUPPERCASE;
    case camelCaseValue;
    case snake_case_value;
    case MixedCase_WithUnderscore;
    case Number2WithDigits;
    case STATUS_OPEN;
    case STATUS__OPEN;
    case in__progress;
    case a_B;
    case HTTPRequest;
    case getHTTPResponse;
    case fooBAR_baz;
    case XMLHttpRequest;
    case ÚčetníDoklad;
    case UserIDs;
    case ListAPIs;
    case getURLs;
    case PDFsExport;
    case UserIDsList;
    case HTTPs;
    case ATest;
    case IOError;
    case HTTP2Request;
    case S3Bucket;
    case XMLSchema;
    case APISettings;
}

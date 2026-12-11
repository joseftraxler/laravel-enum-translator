<?php

declare(strict_types=1);

namespace JosefTraxler\LaravelEnumTranslator\Attributes;

/**
 * The attribute declaration is not inherited from Label, so it is repeated here.
 *
 * @deprecated Use {@see Label} instead, Trans will be removed in 2.0.
 */
#[\Attribute(\Attribute::TARGET_CLASS_CONSTANT)]
class Trans extends Label
{
}

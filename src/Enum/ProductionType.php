<?php

namespace Bling\Enum;

/**
 * Production type.
 */
class ProductionType {
    const OWN = 'P';
    const THIRD_PARTY = 'T';

    public static function description(string $value): string{
        switch ($value) {
            case self::OWN:
                return 'Own production.';

            case self::THIRD_PARTY:
                return 'Third-party production.';
        }

        return 'Undefined.';
    }
}

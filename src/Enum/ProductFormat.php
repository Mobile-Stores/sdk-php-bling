<?php

namespace Bling\Enum;

/**
 * Product format.
 */
class ProductFormat {
    const SIMPLE = 'S';
    const WITH_VARIATIONS = 'V';
    const WITH_COMPOSITION = 'E';

    public static function description(string $value): string{
        switch ($value) {
            case self::SIMPLE:
                return 'Simple.';

            case self::WITH_VARIATIONS:
                return 'With variations.';

            case self::WITH_COMPOSITION:
                return 'With composition.';
        }

        return 'Undefined.';
    }
}

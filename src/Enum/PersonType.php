<?php

namespace Bling\Enum;

/**
 * Person type.
 */
class PersonType {
    const LEGAL_ENTITY = 'J';
    const INDIVIDUAL = 'F';
    const FOREIGN = 'E';

    public static function description(string $value): string{
        switch ($value) {
            case self::LEGAL_ENTITY:
                return 'Legal entity.';

            case self::INDIVIDUAL:
                return 'Individual.';

            case self::FOREIGN:
                return 'Foreign.';
        }

        return 'Undefined.';
    }
}

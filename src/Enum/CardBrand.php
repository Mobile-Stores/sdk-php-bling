<?php

namespace Bling\Enum;

/**
 * Card brand.
 */
class CardBrand {
    const VISA = 1;
    const MASTERCARD = 2;
    const AMERICAN_EXPRESS = 3;
    const SOROCRED = 4;
    const DINERS_CLUB = 5;
    const ELO = 6;
    const HIPERCARD = 7;
    const AURA = 8;
    const CABAL = 9;
    const OTHER = 99;

    public static function description(int $value): string{
        switch ($value) {
            case self::VISA:
                return 'Visa.';

            case self::MASTERCARD:
                return 'Mastercard.';

            case self::AMERICAN_EXPRESS:
                return 'American Express.';

            case self::SOROCRED:
                return 'Sorocred.';

            case self::DINERS_CLUB:
                return 'Diners Club.';

            case self::ELO:
                return 'Elo.';

            case self::HIPERCARD:
                return 'Hipercard.';

            case self::AURA:
                return 'Aura.';

            case self::CABAL:
                return 'Cabal.';

            case self::OTHER:
                return 'Other.';
        }

        return 'Undefined.';
    }
}

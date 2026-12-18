<?php

namespace Bling\Enum;

/**
 * Tax regime code (CRT).
 */
class TaxRegime {
    const SIMPLES_NACIONAL = 1;
    const SIMPLES_NACIONAL_SUBLIMIT_EXCESS = 2;
    const REGULAR_REGIME = 3;
    const MEI = 4;

    public static function description(int $value): string{
        switch ($value) {
            case self::SIMPLES_NACIONAL:
                return 'Simples Nacional.';

            case self::SIMPLES_NACIONAL_SUBLIMIT_EXCESS:
                return 'Simples Nacional, sublimit exceeded.';

            case self::REGULAR_REGIME:
                return 'Regular tax regime.';

            case self::MEI:
                return 'Individual micro-entrepreneur (MEI).';
        }

        return 'Undefined.';
    }
}

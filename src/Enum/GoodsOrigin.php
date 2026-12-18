<?php

namespace Bling\Enum;

/**
 * Origin of the goods.
 */
class GoodsOrigin {
    const NATIONAL = 0;
    const FOREIGN_DIRECT_IMPORT = 1;
    const FOREIGN_DOMESTIC_MARKET = 2;
    const NATIONAL_IMPORT_CONTENT_40_TO_70 = 3;
    const NATIONAL_BASIC_PRODUCTION_PROCESS = 4;
    const NATIONAL_IMPORT_CONTENT_UP_TO_40 = 5;
    const FOREIGN_DIRECT_IMPORT_NO_SIMILAR = 6;
    const FOREIGN_DOMESTIC_MARKET_NO_SIMILAR = 7;
    const NATIONAL_IMPORT_CONTENT_ABOVE_70 = 8;

    public static function description(int $value): string{
        switch ($value) {
            case self::NATIONAL:
                return 'National, except codes 3, 4, 5 and 8.';

            case self::FOREIGN_DIRECT_IMPORT:
                return 'Foreign, direct import.';

            case self::FOREIGN_DOMESTIC_MARKET:
                return 'Foreign, acquired in the domestic market.';

            case self::NATIONAL_IMPORT_CONTENT_40_TO_70:
                return 'National, import content above 40% and up to 70%.';

            case self::NATIONAL_BASIC_PRODUCTION_PROCESS:
                return 'National, basic production process.';

            case self::NATIONAL_IMPORT_CONTENT_UP_TO_40:
                return 'National, import content up to 40%.';

            case self::FOREIGN_DIRECT_IMPORT_NO_SIMILAR:
                return 'Foreign, direct import, no national similar (CAMEX list).';

            case self::FOREIGN_DOMESTIC_MARKET_NO_SIMILAR:
                return 'Foreign, domestic market, no national similar (CAMEX list).';

            case self::NATIONAL_IMPORT_CONTENT_ABOVE_70:
                return 'National, import content above 70%.';
        }

        return 'Undefined.';
    }
}

<?php

namespace Bling\Enum;

/**
 * Public body level.
 */
class PublicBodyType {
    const NONE = 'N';
    const MUNICIPAL = 'M';
    const STATE = 'E';
    const FEDERAL = 'F';

    public static function description(string $value): string{
        switch ($value) {
            case self::NONE:
                return 'Not a public body.';

            case self::MUNICIPAL:
                return 'Municipal.';

            case self::STATE:
                return 'State.';

            case self::FEDERAL:
                return 'Federal.';
        }

        return 'Undefined.';
    }
}

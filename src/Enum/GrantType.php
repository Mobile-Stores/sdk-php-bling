<?php

namespace Bling\Enum;

class GrantType {
    const AUTHORIZATION_CODE = 'authorization_code';
    const REFRESH_TOKEN = 'refresh_token';

    public static function description(string $grantType): string
    {
        switch ($grantType) {
            case self::AUTHORIZATION_CODE:
                return 'Authorization code (on behalf of the Bling user).';

            case self::REFRESH_TOKEN:
                return 'Access token renewal.';
        }

        return 'Undefined.';
    }
}

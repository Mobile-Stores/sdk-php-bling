<?php

namespace Bling;

use Bling\Core\BlingController;
use Bling\Enum\GrantType;
use Bling\Helper\BlingHelper;

class OAuth extends BlingController{

    protected $clientId;
    protected $clientSecret;

    public function getClientId(){
        return $this->clientId;
    }

    public function setClientId($clientId) {
        $this->clientId = $clientId;
        return $this;
    }

    public function getClientSecret(){
        return $this->clientSecret;
    }

    public function setClientSecret($clientSecret) {
        $this->clientSecret = $clientSecret;
        return $this;
    }

    /**
     * Generates a random state (unique per attempt, no sensitive data).
     */
    public function generateState(): string {
        return bin2hex(random_bytes(16));
    }

    /**
     * Builds the URL where the user authorizes the application.
     * The redirect link and the scopes are the ones registered in the app (integrator area).
     *
     * @param string $state Unique identifier of the attempt (validate it on return).
     */
    public function authorizationUrl(string $state): string {
        $query = [
            'response_type' => 'code',
            'client_id' => $this->getClientId(),
            'state' => $state,
        ];

        return self::AUTH_URL . '?' . http_build_query($query);
    }

    /**
     * Exchanges the code received on the redirect for access_token + refresh_token.
     * The code expires in 30 seconds: do the exchange right after the redirect.
     *
     * @param string $code "code" parameter returned on the redirect URL.
     */
    public function exchangeCode(string $code){
        return $this->token([
            'grant_type' => GrantType::AUTHORIZATION_CODE,
            'code' => $code,
        ]);
    }

    /**
     * Renews the access_token using the refresh_token (valid for 30 days).
     * Always store the new refresh_token returned.
     */
    public function refreshToken(string $refreshToken){
        return $this->token([
            'grant_type' => GrantType::REFRESH_TOKEN,
            'refresh_token' => $refreshToken,
        ]);
    }

    /**
     * The client_id and client_secret go in the Authorization header (Basic), never in the body.
     */
    protected function token(array $data){
        return $this->request('POST', self::TOKEN_URL, [
            'headers' => [
                'Authorization' => BlingHelper::basicAuth((string)$this->getClientId(), (string)$this->getClientSecret()),
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => $data,
        ], false);
    }

}

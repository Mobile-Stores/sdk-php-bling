<?php

namespace Bling\Core;

use Exception;
use GuzzleHttp\Exception\RequestException;
use Bling\Exceptions\BlingException;

class BlingController extends BlingHttp{
    protected $token;
    
    /** @var callable|null */
    private static $invalidTokenHandler;

    public function __construct(array $config = []) {
        parent::__construct($config);
    }

    public function getToken(){
        return $this->token;
    }

    public function setToken($token) {
        $this->token = $token; 
        return $this;
    }
    
    public static function onInvalidToken(?callable $handler): void{
        self::$invalidTokenHandler = $handler;
    }
    
    private function isInvalidToken(RequestException $ex): bool{
        $response = $ex->getResponse();

        if ($response === null) {
            return false;
        }

        $body = json_decode((string) $response->getBody());

        return isset($body->error->type) && $body->error->type === 'invalid_token';
    }

    /**
     * Executes the request and returns the decoded body (stdClass).
     * Responses without a body (e.g. 204 on DELETE) return null.
     *
     * @param bool $authenticated Sends the Authorization Bearer header with the configured token.
     */
    protected function request(string $method, string $uri, array $options = [], bool $authenticated = true, bool $returnHeaders = false){
        if($authenticated){
            $options['headers'] = array_merge([
                'Authorization' => 'Bearer ' . $this->getToken(),
            ], $options['headers'] ?? []);
        }

        try{
            $response = $this->http->request($method, $uri, $options);

            $body = json_decode((string)$response->getBody());

            if (!$returnHeaders) {
                return $body;
            }

            return [
                'status'  => $response->getStatusCode(),
                'headers' => $response->getHeaders(),
                'body'    => $body,
            ];

        } catch (RequestException $ex) {
            $exception = BlingException::fromGuzzleException($ex);

            if (self::$invalidTokenHandler !== null && $this->isInvalidToken($ex)) {
                call_user_func(self::$invalidTokenHandler, $exception, $this);
            }

            throw $exception;
        } catch (Exception $ex) {
            throw new BlingException($ex);
        }
    }
}

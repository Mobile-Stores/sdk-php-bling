<?php

namespace Bling\Core;

use Exception;
use GuzzleHttp\Exception\RequestException;
use Bling\Exceptions\BlingException;

class BlingController extends BlingHttp{
    protected $token;
    
    /** @var callable|null */
    private static $invalidTokenHandler;
    
    private $retryRequested = false;
    private $retryAttempts = 0;
    const MAX_RETRIES = 3;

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
    
    public function retry(?string $token = null): void{
        if ($token !== null) {
            $this->setToken($token);
        }

        $this->retryRequested = true;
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

    protected function request(string $method, string $uri, array $options = [], bool $authenticated = true, bool $returnHeaders = false){
        try{
            
            $result = $this->send($method, $uri, $options, $authenticated, $returnHeaders);
            $this->retryAttempts = 0;

            return $result;

        } catch (RequestException $ex) {
            
            $exception = BlingException::fromGuzzleException($ex);

            if (self::$invalidTokenHandler === null
                || !$this->isInvalidToken($ex)
                || $this->retryAttempts >= self::MAX_RETRIES) {
                
                $this->retryAttempts = 0;
                throw $exception;
            }

            $this->retryRequested = false;
            call_user_func(self::$invalidTokenHandler, $exception, $this);

            if (!$this->retryRequested) {
                throw $exception;
            }

            $this->retryRequested = false;
            $this->retryAttempts++;

            return $this->request($method, $uri, $options, $authenticated, $returnHeaders);
            
        } catch (Exception $ex) {
            
            $this->retryAttempts = 0;
            throw new BlingException($ex);
            
        }
    }
    
    private function send(string $method, string $uri, array $options = [], bool $authenticated, bool $returnHeaders){                
        if ($authenticated) {
            $options['headers'] = array_merge($options['headers'] ?? [], [
                'Authorization' => 'Bearer ' . $this->getToken(),
            ]);
        }

        $response = $this->http->request($method, $uri, $options);
        $body = json_decode((string) $response->getBody());

        if (!$returnHeaders) {
            return $body;
        }

        return [
            'status'  => $response->getStatusCode(),
            'headers' => $response->getHeaders(),
            'body'    => $body,
        ];
    }
}

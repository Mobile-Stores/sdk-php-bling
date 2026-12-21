<?php

namespace Bling\Core;

use Exception;
use GuzzleHttp\Exception\RequestException;
use Bling\Exceptions\BlingException;

class BlingController extends BlingHttp{
    protected $token;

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
            throw BlingException::fromGuzzleException($ex);
        } catch (Exception $ex) {
            throw new BlingException($ex);
        }
    }
}

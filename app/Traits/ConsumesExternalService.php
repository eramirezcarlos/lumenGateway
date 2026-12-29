<?php

namespace App\Traits;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Symfony\Component\HttpKernel\Exception\HttpException;

trait ConsumesExternalService{

    public ?\GuzzleHttp\Client $client = null;

    protected int $lastStatusCode = 200;

    public function getLastStatusCode(): int
    {
        return $this->lastStatusCode;
    }

    /***
     * Send a request to any service
     * @return string
     */
    public function performRequest($method, $requestUrl, $formParams= [], $headers= []):string
    {

        $client = $this->client ?? new Client([
            'base_uri' => $this->baseUri
        ]);

        if (isset($this->secret)) {
            $headers['Authorization'] = $this->secret;
        }

        try{
            $response =  $client->request($method, $requestUrl,
                ['form_params'=> $formParams, 'headers'=>$headers ]);

            $this->lastStatusCode = $response->getStatusCode();
            return $response->getBody()->getContents();

        } catch (ConnectException $e) {
            throw new HttpException(503, 'Service unavailable');
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $this->lastStatusCode = $response->getStatusCode();
                return $response->getBody()->getContents();
            }
            throw new HttpException(503, 'Service unavailable');
        }
    }
}
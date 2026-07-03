<?php

namespace Nakatsinho\EmolaMv;

use Exception;
use Nakatsinho\EmolaMv\Contracts\EmolaContract;

class Request implements EmolaContract
{
    protected string $host;
    protected bool $fake = false;
    protected string $responseCode = '0';
    protected string $responseStatus = '';
    protected string $partnerCode;
    protected string $language;
    protected string $key;
    protected string $username;
    protected string $password;

    public function __construct(
        string $host,
        string $username,
        string $password,
        string $key,
        string $partnerCode,
        string $language = 'pt'
    ) {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->key = $key;
        $this->partnerCode = $partnerCode;
        $this->language = $language;
    }

    public function setFake(bool $fake, string $responseCode, string $status): EmolaContract
    {
        $this->fake = $fake;
        $this->responseCode = $responseCode;
        $this->responseStatus = $status;
        return $this;
    }

    public function c2b(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $transactionReference,
        string $smsContent
    ): Transaction {
        $data = [
            'Input' => [
                'username' => $this->username,
                'password' => $this->password,
                'wscode' => 'pushUssdMessage',
                'param' => [
                    ['name' => 'partnerCode', 'value' => $this->partnerCode],
                    ['name' => 'msisdn', 'value' => $msisdn],
                    ['name' => 'smsContent', 'value' => $smsContent],
                    ['name' => 'transAmount', 'value' => $amount],
                    ['name' => 'transId', 'value' => $transactionID],
                    ['name' => 'language', 'value' => $this->language],
                    ['name' => 'refNo', 'value' => $transactionReference],
                    ['name' => 'key', 'value' => $this->key],
                ],
                'rawData' => '?',
            ],
        ];

        try {
            $client = $this->soapClient($data);
            $response = $client->__soapCall('gwOperation', $data);
        } catch (Exception $e) {
            $response = $e->getMessage();
        }

        return new Transaction($response);
    }

    public function b2c(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $smsContent
    ): Transaction {
        $data = [
            'Input' => [
                'username' => $this->username,
                'password' => $this->password,
                'wscode' => 'pushUssdDisbursementB2C',
                'param' => [
                    ['name' => 'partnerCode', 'value' => $this->partnerCode],
                    ['name' => 'msisdn', 'value' => $msisdn],
                    ['name' => 'smsContent', 'value' => $smsContent],
                    ['name' => 'transAmount', 'value' => $amount],
                    ['name' => 'transId', 'value' => $transactionID],
                    ['name' => 'key', 'value' => $this->key],
                ],
                'rawData' => '?',
            ],
        ];

        try {
            $client = $this->soapClient($data);
            $response = $client->__soapCall('gwOperation', $data);
        } catch (Exception $e) {
            $response = $e->getMessage();
        }

        return new Transaction($response);
    }

    public function transaction(string $transactionID, string $transactionType)
    {
        $data = [
            'Input' => [
                'username' => $this->username,
                'password' => $this->password,
                'wscode' => 'pushUssdQueryTrans',
                'param' => [
                    ['name' => 'partnerCode', 'value' => $this->partnerCode],
                    ['name' => 'transId', 'value' => $transactionID],
                    ['name' => 'key', 'value' => $this->key],
                    ['name' => 'transType', 'value' => $transactionType],
                ],
                'rawData' => '?',
            ],
        ];

        try {
            $client = $this->soapClient($data);
            $response = $client->__soapCall('gwOperation', $data);
        } catch (Exception $e) {
            $response = $e->getMessage();
        }

        return $response;
    }

    public function beneficiary(string $msisdn, string $transactionID)
    {
        $data = [
            'Input' => [
                'username' => $this->username,
                'password' => $this->password,
                'wscode' => 'queryBeneficiaryName',
                'param' => [
                    ['name' => 'transId', 'value' => $transactionID],
                    ['name' => 'partnerCode', 'value' => $this->partnerCode],
                    ['name' => 'msisdn', 'value' => $msisdn],
                    ['name' => 'key', 'value' => $this->key],
                ],
                'rawData' => '?',
            ],
        ];

        try {
            $client = $this->soapClient($data);
            $response = $client->__soapCall('gwOperation', $data);
        } catch (Exception $e) {
            $response = $e->getMessage();
        }

        return $response;
    }

    public function accountBalance(string $transactionID)
    {
        $data = [
            'Input' => [
                'username' => $this->username,
                'password' => $this->password,
                'wscode' => 'queryAccountBalance',
                'param' => [
                    ['name' => 'transId', 'value' => $transactionID],
                    ['name' => 'partnerCode', 'value' => $this->partnerCode],
                    ['name' => 'key', 'value' => $this->key],
                ],
                'rawData' => '?',
            ],
        ];

        try {
            $client = $this->soapClient($data);
            $response = $client->__soapCall('gwOperation', $data);
        } catch (Exception $e) {
            $response = $e->getMessage();
        }

        return $response;
    }

    /**
     * Returns a real SoapClient or a fake stub depending on the mode.
     */
    protected function soapClient(array $data)
    {
        return $this->fake
            ? $this->fakeClient($data)
            : new \SoapClient($this->host, ['trace' => 1, 'cache_wsdl' => WSDL_CACHE_NONE]);
    }

    protected function fakeClient(array $data)
    {
        $responseCode = $this->responseCode;
        $responseStatus = $this->responseStatus;

        return new class ($responseCode, $responseStatus) {
            private string $responseCode;
            private string $responseStatus;

            public function __construct(string $responseCode, string $responseStatus)
            {
                $this->responseCode = $responseCode;
                $this->responseStatus = $responseStatus;
            }

            public function __soapCall($functionName, $arguments, $options = null, $inputHeaders = null, &$outputHeaders = null)
            {
                $requestId = (string) random_int(100000000000000, 999999999999999);
                $code = $this->responseCode === '0' ? '0' : '6003';

                $response = new \stdClass();
                $response->error = $code;
                $response->original = Response::generateResponse($code, $requestId, $arguments['Input']['wscode']);
                $response->gwtransid = (string) random_int(100000000000000, 999999999999999);

                return $response;
            }
        };
    }
}

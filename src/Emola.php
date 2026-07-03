<?php

namespace Nakatsinho\EmolaMv;

class Emola
{
    protected bool $fake = false;
    protected string $status = '';
    protected string $responseCode = '0';

    protected string $wsdl;
    protected string $username;
    protected string $password;
    protected string $key;
    protected string $partnerCode;
    protected string $language;

    public function __construct(
        string $wsdl,
        string $username,
        string $password,
        string $key,
        string $partnerCode,
        string $language = 'pt'
    ) {
        $this->wsdl = $wsdl;
        $this->username = $username;
        $this->password = $password;
        $this->key = $key;
        $this->partnerCode = $partnerCode;
        $this->language = $language;
    }

    /**
     * Enable fake/test mode so no real SOAP calls are made.
     */
    public function fake(string $responseCode = '0', string $status = ''): void
    {
        $this->fake = true;
        $this->status = $status;
        $this->responseCode = $responseCode;
    }

    /**
     * Reset fake mode back to production.
     */
    public function reset(): void
    {
        $this->fake = false;
        $this->status = '';
        $this->responseCode = '0';
    }

    public function c2b(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $transactionReference,
        string $smsContent
    ): Transaction {
        return $this->buildRequest()->c2b($amount, $msisdn, $transactionID, $transactionReference, $smsContent);
    }

    public function b2c(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $smsContent
    ): Transaction {
        return $this->buildRequest()->b2c($amount, $msisdn, $transactionID, $smsContent);
    }

    public function transaction(string $transactionID, string $transactionType)
    {
        return $this->buildRequest()->transaction($transactionID, $transactionType);
    }

    public function beneficiary(string $msisdn, string $transactionID)
    {
        return $this->buildRequest()->beneficiary($msisdn, $transactionID);
    }

    public function accountBalance(string $transactionID)
    {
        return $this->buildRequest()->accountBalance($transactionID);
    }

    protected function buildRequest(): Request
    {
        $request = new Request(
            $this->wsdl,
            $this->username,
            $this->password,
            $this->key,
            $this->partnerCode,
            $this->language
        );

        return $request->setFake($this->fake, $this->responseCode, $this->status);
    }
}

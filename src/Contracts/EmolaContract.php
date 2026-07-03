<?php

namespace Nakatsinho\EmolaMv\Contracts;

use Nakatsinho\EmolaMv\Transaction;

interface EmolaContract
{
    public function c2b(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $transactionReference,
        string $smsContent
    ): Transaction;

    public function b2c(
        float $amount,
        string $msisdn,
        string $transactionID,
        string $smsContent
    ): Transaction;

    public function transaction(string $transactionID, string $transactionType);

    public function beneficiary(string $msisdn, string $transactionID);

    public function accountBalance(string $transactionID);

    public function setFake(bool $fake, string $responseCode, string $status): EmolaContract;
}

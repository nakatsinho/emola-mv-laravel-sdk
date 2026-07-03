<?php

namespace Nakatsinho\EmolaMv\Facades;

use Illuminate\Support\Facades\Facade;
use Nakatsinho\EmolaMv\Transaction;

/**
 * @method static void fake(string $responseCode = '0', string $status = '')
 * @method static void reset()
 * @method static Transaction c2b(float $amount, string $msisdn, string $transactionID, string $transactionReference, string $smsContent)
 * @method static Transaction b2c(float $amount, string $msisdn, string $transactionID, string $smsContent)
 * @method static mixed transaction(string $transactionID, string $transactionType)
 * @method static mixed beneficiary(string $msisdn, string $transactionID)
 * @method static mixed accountBalance(string $transactionID)
 *
 * @see \Nakatsinho\EmolaMv\Emola
 */
class Emola extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'emola';
    }
}

<?php

namespace Nakatsinho\EmolaMv;

use Exception;
use Nakatsinho\EmolaMv\Contracts\TransactionContract;

/**
 * @property string $responseCode
 * @property string $transactionID
 * @property string $conversationID
 * @property string $transactionStatus
 * @property string $thirdPartyReference
 * @property string $responseDescription
 */
class Transaction implements TransactionContract
{
    /** @var object */
    protected object $attributes;

    /** @var \SimpleXMLElement|null */
    protected $xml;

    public function __construct($response)
    {
        if (is_string($response)) {
            throw new Exception($response);
        }

        $this->attributes = $response;

        if (!empty($response->original)) {
            $cleanXml = preg_replace('/(<\/?)(\w+):([^>]*>)/', '$1$3', $response->original);
            $parsed = simplexml_load_string($cleanXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            $this->xml = $parsed !== false ? $parsed : null;
        }
    }

    public function toArray(): array
    {
        if (empty($this->xml)) {
            return [
                'error' => $this->attributes->error,
                'original' => [],
                'gwtransid' => $this->attributes->gwtransid ?? null,
            ];
        }

        $array = $this->xmlToArray($this->xml);
        $responseKey = $this->findResponseKey($array['Body']);

        return [
            'error' => 0,
            'original' => [
                'errorCode' => $array['Body'][$responseKey]['return']['errorCode'],
                'message' => $array['Body'][$responseKey]['return']['message'],
                'requestId' => $array['Body'][$responseKey]['return']['reqeustId'],
            ],
            'gwtransid' => $this->attributes->gwtransid ?? null,
        ];
    }

    protected function xmlToArray($xmlObject): array
    {
        $out = [];
        foreach ((array) $xmlObject as $index => $node) {
            $out[$index] = (is_object($node) || is_array($node)) ? $this->xmlToArray($node) : $node;
        }
        return $out;
    }

    protected function findResponseKey(array $body): string
    {
        foreach ($body as $key => $value) {
            if (strpos($key, 'Response') !== false) {
                return $key;
            }
        }

        throw new Exception('Response key not found in SOAP body');
    }
}

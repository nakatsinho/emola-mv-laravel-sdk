<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Emola WSDL Endpoint
    |--------------------------------------------------------------------------
    |
    | The WSDL URL provided by Emola MV for SOAP communication.
    |
    */
    'wsdl' => env('EMOLA_WSDL', ''),

    /*
    |--------------------------------------------------------------------------
    | Emola Credentials
    |--------------------------------------------------------------------------
    */
    'username' => env('EMOLA_USERNAME', ''),
    'password' => env('EMOLA_PASSWORD', ''),
    'key' => env('EMOLA_KEY', ''),
    'partner_code' => env('EMOLA_PARTNER_CODE', ''),

    /*
    |--------------------------------------------------------------------------
    | Language
    |--------------------------------------------------------------------------
    |
    | Accepted values: 'pt' (Portuguese) or 'en' (English).
    |
    */
    'language' => env('EMOLA_LANGUAGE', 'pt'),

];

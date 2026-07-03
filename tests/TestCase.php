<?php

namespace Nakatsinho\EmolaMv\Tests;

use Nakatsinho\EmolaMv\Facades\Emola;
use Nakatsinho\EmolaMv\Providers\EmolaServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [EmolaServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Emola' => Emola::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('emola.wsdl', 'http://fake.example.com/gateway?wsdl');
        $app['config']->set('emola.username', 'test_user');
        $app['config']->set('emola.password', 'test_pass');
        $app['config']->set('emola.key', 'test_key_abc123');
        $app['config']->set('emola.partner_code', '12345');
        $app['config']->set('emola.language', 'pt');
    }
}

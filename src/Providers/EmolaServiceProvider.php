<?php

namespace Nakatsinho\EmolaMv\Providers;

use Illuminate\Support\ServiceProvider;
use Nakatsinho\EmolaMv\Emola;

class EmolaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/emola.php',
            'emola'
        );

        $this->app->singleton('emola', function ($app) {
            return new Emola(
                $app['config']->get('emola.wsdl', ''),
                $app['config']->get('emola.username', ''),
                $app['config']->get('emola.password', ''),
                $app['config']->get('emola.key', ''),
                (string) $app['config']->get('emola.partner_code', ''),
                $app['config']->get('emola.language', 'pt')
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/emola.php' => config_path('emola.php'),
            ], 'emola-config');
        }
    }
}

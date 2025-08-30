<?php

namespace CodeKoKura\LaravelOwnable\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use CodeKoKura\LaravelOwnable\OwnableServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            OwnableServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        config()->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);
    }
}
<?php

declare(strict_types=1);

namespace VietnamToolkit\Tests\Laravel;

use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use VietnamToolkit\Laravel\VietnamToolkitServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * @param Application $app
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [VietnamToolkitServiceProvider::class];
    }

    /**
     * @param Application $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'toolkit');
        $app['config']->set('database.connections.toolkit', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}

<?php

namespace Lifnaio\LifnaUi\Tests;

use Lifnaio\LifnaUi\LifnaUiServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [LifnaUiServiceProvider::class];
    }
}

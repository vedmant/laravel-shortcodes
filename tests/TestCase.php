<?php

namespace Vedmant\LaravelShortcodes\Tests;

use Orchestra\Testbench\TestCase as TestBenchTestCase;
use Vedmant\LaravelShortcodes\Manager;

class TestCase extends TestBenchTestCase
{
    /**
     * @var Manager
     */
    protected $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = $this->app->make('shortcodes');
    }

    protected function getPackageProviders($app): array
    {
        return [\Vedmant\LaravelShortcodes\LaravelShortcodesServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Shortcodes' => \Vedmant\LaravelShortcodes\Facades\Shortcodes::class,
        ];
    }
}

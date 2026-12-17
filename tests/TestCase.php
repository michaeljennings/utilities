<?php

namespace MichaelJennings\Utilities\Tests;

use MichaelJennings\Utilities\UtilityServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

class TestCase extends OrchestraTestCase
{
    /**
     * Setup the test environment.
     */
    public function setUp(): void
    {
        parent::setUp();

        if (method_exists($this, 'loadFixtures')) {
            $this->loadFixtures();
        }
    }

    /**
     * Get package providers.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array
     */
    protected function getPackageProviders($app)
    {
        return [
            UtilityServiceProvider::class,
        ];
    }
}

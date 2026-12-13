<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        // Check the environment before database tests can run.
        if (! $app->environment('testing')
            || $app->configurationIsCached()
        ) {
            throw new LogicException(
                'Test require testing mode and 
uncached configuration.'
            );
        }

        $connection = $app
            ->make('db')
            ->connection();

        if (
            $connection->getDriverName() !== 'mysql'
            || $connection->getDatabaseName() !==
'aproject_test'
            || $connection->getConfig('host') !==
'127.0.0.1'
            || (string) $connection
                ->getConfig('port') !== '3306'
            || (string) $connection
                ->getConfig('unix_socket') !== ''
        ) {
            throw new LogicException(
                'Tests must use the local 
aproject_test database.'
            );
        }

        return $app;
    }
}

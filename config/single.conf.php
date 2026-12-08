<?php

use Behat\Config\Config;
use Behat\Config\Profile;
use Behat\Config\Suite;

return (new Config())
    ->withProfile((new Profile('default', [
        'autoload' => [
            '' => '%paths.base%/../features/bootstrap',
        ],
    ]))
        ->withSuite((new Suite('default'))
            ->addContext(
                'FeatureContext',
                [
                    'parameters' => [
                        'server' => 'hub.lambdatest.com',
                        'user' => 'YOUR LT_USERNAME',
                        'key' => 'YOUR LT_ACCESS_KEY',
                        'capabilities' => [
                            'build' => 'behat-selenium-sample',
                            'name' => 'single-behat-test',
                        ],
                        'environments' => [
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest',
                                'platformName' => 'Windows10',
                            ],
                        ],
                    ],
                ]
            )
            ->withPaths('%paths.base%/../features')));

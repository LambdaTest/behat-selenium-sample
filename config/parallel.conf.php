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
                        ],
                        'environments' => [
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest',
                                'platformName' => 'Windows 10',
                                'name' => 'parallel behat test latest',
                            ],
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest-1',
                                'platformName' => 'Windows 10',
                                'name' => 'parallel behat test latest-1',
                            ],
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest-2',
                                'platformName' => 'Windows 10',
                                'name' => 'parallel behat test latest-2',
                            ],
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest-3',
                                'platformName' => 'Windows 10',
                                'name' => 'parallel behat test latest-3',
                            ],
                            [
                                'browserName' => 'chrome',
                                'browserVersion' => 'latest-4',
                                'platformName' => 'Windows 10',
                                'name' => 'parallel behat test latest-4',
                            ],
                        ],
                    ],
                ]
            )
            ->withPaths('%paths.base%/../features')));

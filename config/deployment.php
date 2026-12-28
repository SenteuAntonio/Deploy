<?php

return [
    'network' => [
        'blocked_target_addresses' => [
            '89.117.52.63',
            '2a02:c207:2317:6597::1',
            '10.200.0.1',
            '10.200.16.1',
            '10.200.21.1',
            '10.200.23.1',
            '10.200.24.1',
            '10.200.25.1',
        ],
    ],

    'ssh' => [
        'connect_timeout' => 10,
        'command_timeout' => 15,
        'maximum_output_bytes' => 65536,
    ],

    'default_profile' => 'ubuntu-24.04-openlitespeed-php83',

    'profiles' => [

        'ubuntu-24.04-openlitespeed-php83' => [

            'name' => 'Ubuntu 24.04 + OpenLiteSpeed + PHP 8.3',

            'operating_system' => [
                'family' => 'ubuntu',
                'version' => '24.04',
            ],

            'web_server' => [
                'type' => 'openlitespeed',
                'required' => true,
                'minimum_version' => '1.8.0',
            ],

            'php' => [
                'version' => '8.3',
                'runtime' => 'lsapi',
                'required' => true,
                'minimum_version' => '8.3.0',

                'extensions' => [
                    'bcmath',
                    'ctype',
                    'curl',
                    'dom',
                    'fileinfo',
                    'filter',
                    'hash',
                    'mbstring',
                    'openssl',
                    'pdo',
                    'pdo_mysql',
                    'session',
                    'tokenizer',
                    'xml',
                    'zip',
                ],

                'optional_extensions' => [
                    'intl',
                    'redis',
                ],

                'ioncube' => [
                    'enabled' => false,
                    'optional' => true,
                ],
            ],

            'database' => [
                'type' => 'mariadb',
                'required' => true,
                'minimum_version' => '10.11.0',
            ],

            'cache' => [
                'type' => 'redis',
                'required' => true,
                'minimum_version' => '7.0.0',
            ],

            'composer' => [
                'required' => true,
                'minimum_version' => '2.0.0',
            ],

            'deployment' => [
                'framework' => 'laravel',
                'health_check_required' => true,
                'preserve_existing_configuration' => true,
                'require_approval_for_changes' => true,
            ],
        ],
    ],
];

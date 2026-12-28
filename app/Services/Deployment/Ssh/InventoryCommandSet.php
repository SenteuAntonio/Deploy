<?php

namespace App\Services\Deployment\Ssh;

use InvalidArgumentException;

final class InventoryCommandSet
{
    private const COMMAND_TIMEOUT_SECONDS = 10;

    private const COMMANDS = [
        'os_release' => 'cat /etc/os-release',

        'openlitespeed_status' => 'systemctl is-active lsws',
        'openlitespeed_version' => '/usr/local/lsws/bin/lshttpd -v',

        'php_cli_version' => 'php -v',
        'php_lsapi_version' => '/usr/local/lsws/lsphp83/bin/lsphp -v',
        'php_lsapi_extensions' => '/usr/local/lsws/lsphp83/bin/lsphp -m',

        'mariadb_version' => 'mariadb --version',
        'mariadb_status' => 'systemctl is-active mariadb',

        'redis_version' => 'redis-server --version',
        'redis_status' => 'systemctl is-active redis-server',

        'composer_version' => 'composer --version --no-ansi',
    ];

    public function get(string $operation): string
    {
        if (! isset(self::COMMANDS[$operation])) {
            throw new InvalidArgumentException(
                'Unsupported inventory operation.'
            );
        }

        return '/usr/bin/timeout --signal=TERM --kill-after=2s '
            . self::COMMAND_TIMEOUT_SECONDS
            . 's '
            . self::COMMANDS[$operation]
            . ' 2>&1; __oxdes_exit_status=$?; '
            . 'printf \'\\n__OXDES_EXIT_STATUS__=%s\\n\' "$__oxdes_exit_status"';
    }

    public function operations(): array
    {
        return array_keys(self::COMMANDS);
    }
}

<?php

namespace Tests\Unit;

use App\Services\Deployment\Ssh\InventoryCommandSet;
use InvalidArgumentException;
use Tests\TestCase;

class InventoryCommandSetTest extends TestCase
{
    public function test_all_inventory_operations_have_fixed_timeout_wrappers(): void
    {
        $commands = app(InventoryCommandSet::class);

        $this->assertCount(11, $commands->operations());

        foreach ($commands->operations() as $operation) {
            $command = $commands->get($operation);

            $this->assertStringStartsWith(
                '/usr/bin/timeout --signal=TERM --kill-after=2s 10s ',
                $command
            );

            $this->assertStringContainsString(
                ' 2>&1; __oxdes_exit_status=$?; ',
                $command
            );

            $this->assertStringContainsString(
                '__OXDES_EXIT_STATUS__=%s',
                $command
            );
        }
    }

    public function test_os_release_operation_returns_expected_command(): void
    {
        $command = app(InventoryCommandSet::class)->get('os_release');

        $this->assertSame(
            '/usr/bin/timeout --signal=TERM --kill-after=2s 10s '
            . 'cat /etc/os-release 2>&1; __oxdes_exit_status=$?; '
            . 'printf \'\\n__OXDES_EXIT_STATUS__=%s\\n\' '
            . '"$__oxdes_exit_status"',
            $command
        );
    }

    public function test_lsapi_extensions_operation_uses_lsapi_php_binary(): void
    {
        $command = app(InventoryCommandSet::class)
            ->get('php_lsapi_extensions');

        $this->assertStringContainsString(
            '/usr/local/lsws/lsphp83/bin/lsphp -m',
            $command
        );
    }

    public function test_unsupported_operation_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(InventoryCommandSet::class)->get('arbitrary_command');
    }
}

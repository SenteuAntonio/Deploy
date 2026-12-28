<?php

namespace Tests\Unit;

use App\Services\Deployment\Ssh\InventoryCommandResult;
use PHPUnit\Framework\TestCase;

class InventoryCommandResultTest extends TestCase
{
    public function test_zero_exit_status_means_success(): void
    {
        $result = new InventoryCommandResult(
            'os_release',
            'ID=ubuntu',
            0
        );

        $this->assertTrue($result->succeeded());
        $this->assertFalse($result->commandTimedOut());
    }

    public function test_nonzero_exit_status_is_preserved(): void
    {
        $result = new InventoryCommandResult(
            'openlitespeed_status',
            'inactive',
            3
        );

        $this->assertFalse($result->succeeded());
        $this->assertSame('inactive', $result->output);
    }

    public function test_missing_exit_status_remains_unknown(): void
    {
        $result = new InventoryCommandResult(
            'mariadb_status',
            'active',
            null
        );

        $this->assertNull($result->succeeded());
    }

    public function test_timeout_exit_status_is_detected(): void
    {
        $result = new InventoryCommandResult(
            'composer_version',
            '',
            124
        );

        $this->assertTrue($result->commandTimedOut());
    }
}

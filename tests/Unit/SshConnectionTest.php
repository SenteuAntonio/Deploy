<?php

namespace Tests\Unit;

use App\Services\Deployment\Ssh\InventoryCommandSet;
use App\Services\Deployment\Ssh\SshConnection;
use InvalidArgumentException;
use Tests\TestCase;

class SshConnectionTest extends TestCase
{
    private function makeConnection(array $overrides = []): SshConnection
    {
        $config = array_merge([
            'host' => 'example.com',
            'port' => 22,
            'username' => 'inventory-reader',
            'expectedFingerprint' => str_repeat('A', 43),
            'privateKey' => 'placeholder-private-key',
            'privateKeyPassphrase' => null,
            'connectTimeout' => 10,
            'commandTimeout' => 15,
            'maximumOutputBytes' => 65536,
        ], $overrides);

        return new SshConnection(
            app(InventoryCommandSet::class),
            app(\App\Services\Deployment\Ssh\TargetAddressPolicy::class),
            $config['host'],
            $config['port'],
            $config['username'],
            $config['expectedFingerprint'],
            $config['privateKey'],
            $config['privateKeyPassphrase'],
            $config['connectTimeout'],
            $config['commandTimeout'],
            $config['maximumOutputBytes'],
        );
    }

    public function test_valid_configuration_constructs_without_connecting(): void
    {
        $connection = $this->makeConnection();

        $this->assertInstanceOf(SshConnection::class, $connection);
    }

    public function test_invalid_host_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['host' => 'example.com/path']);
    }

    public function test_invalid_username_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['username' => "inventory reader"]);
    }

    public function test_invalid_port_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['port' => 70000]);
    }

    public function test_invalid_fingerprint_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['expectedFingerprint' => 'invalid']);
    }

    public function test_empty_private_key_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['privateKey' => '']);
    }

    public function test_invalid_connection_timeout_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['connectTimeout' => 0]);
    }

    public function test_invalid_command_timeout_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['commandTimeout' => 61]);
    }

    public function test_output_limit_below_minimum_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['maximumOutputBytes' => 512]);
    }

    public function test_output_limit_above_maximum_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeConnection(['maximumOutputBytes' => 300000]);
    }
}

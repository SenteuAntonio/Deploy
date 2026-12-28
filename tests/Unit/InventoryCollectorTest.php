<?php

namespace Tests\Unit;

use App\Services\Deployment\ServerInventoryService;
use App\Services\Deployment\Ssh\InventoryCommandResult;
use App\Services\Deployment\Ssh\InventoryCommandSet;
use App\Services\Deployment\Ssh\InventoryCollector;
use App\Services\Deployment\Ssh\InventorySshClient;
use App\Services\Deployment\Ssh\InventoryConnectionException;
use Tests\TestCase;
use RuntimeException;

class FakeInventorySshClient implements InventorySshClient
{
    public array $executed = [];
    public bool $disconnected = false;

    public function __construct(
        private array $results = [],
        private array $failures = [],
        private array $transportFailures = [],
    ) {}

    public function execute(string $operation): InventoryCommandResult
    {
        $this->executed[] = $operation;

        if (in_array($operation, $this->transportFailures, true)) {
            throw new InventoryConnectionException('Simulated SSH transport failure.');
        }

        if (in_array($operation, $this->failures, true)) {
            throw new RuntimeException('Simulated SSH operation failure.');
        }

        return $this->results[$operation]
            ?? new InventoryCommandResult($operation, '', 1);
    }

    public function disconnect(): void
    {
        $this->disconnected = true;
    }
}

class InventoryCollectorTest extends TestCase
{
    private function successfulResults(): array
    {
        return [
            'os_release' => new InventoryCommandResult(
                'os_release',
                "ID=ubuntu\nVERSION_ID=\"24.04\"\n",
                0
            ),
            'openlitespeed_status' => new InventoryCommandResult(
                'openlitespeed_status', "active\n", 0
            ),
            'openlitespeed_version' => new InventoryCommandResult(
                'openlitespeed_version', "OpenLiteSpeed/1.9.4\n", 0
            ),
            'php_cli_version' => new InventoryCommandResult(
                'php_cli_version', "PHP 8.3.6 (cli)\n", 0
            ),
            'php_lsapi_version' => new InventoryCommandResult(
                'php_lsapi_version', "PHP 8.3.36 (litespeed)\n", 0
            ),
            'php_lsapi_extensions' => new InventoryCommandResult(
                'php_lsapi_extensions',
                "[PHP Modules]\nbcmath\nctype\ncurl\ndom\nfileinfo\nfilter\nhash\nmbstring\nopenssl\nPDO\npdo_mysql\nsession\ntokenizer\nxml\nzip\n",
                0
            ),
            'mariadb_version' => new InventoryCommandResult(
                'mariadb_version',
                "mariadb from 10.11.19-MariaDB\n",
                0
            ),
            'mariadb_status' => new InventoryCommandResult(
                'mariadb_status', "active\n", 0
            ),
            'redis_version' => new InventoryCommandResult(
                'redis_version', "Redis server v=7.0.15\n", 0
            ),
            'redis_status' => new InventoryCommandResult(
                'redis_status', "active\n", 0
            ),
            'composer_version' => new InventoryCommandResult(
                'composer_version', "Composer version 2.8.0\n", 0
            ),
        ];
    }

    public function test_collector_builds_normalized_inventory_and_disconnects(): void
    {
        $client = new FakeInventorySshClient($this->successfulResults());

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($client->disconnected);
        $this->assertCount(11, $client->executed);

        $this->assertSame('ubuntu', $result->facts['operating_system']['family']);
        $this->assertSame('24.04', $result->facts['operating_system']['version']);
        $this->assertSame('8.3.36', $result->facts['php']['lsapi']['version']);
        $this->assertSame('8.3.6', $result->facts['php']['cli']['version']);
        $this->assertSame('10.11.19', $result->facts['database']['version'] ?? null);
        $this->assertSame('7.0.15', $result->facts['cache']['version']);
        $this->assertSame('2.8.0', $result->facts['composer']['version']);
        $this->assertSame('success', $result->operations['os_release']['status']);
    }

    public function test_failed_operations_remain_unknown(): void
    {
        $results = $this->successfulResults();
        unset($results['php_lsapi_extensions']);

        $client = new FakeInventorySshClient(
            $results,
            ['php_lsapi_extensions']
        );

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($client->disconnected);
        $this->assertSame(
            'failed',
            $result->operations['php_lsapi_extensions']['status']
        );
        $this->assertArrayNotHasKey(
            'extensions',
            $result->facts['php']['lsapi']
        );
        $this->assertSame('unknown', $this->checkStatus(
            $result->inventory,
            'php_extension_bcmath'
        ));
    }

    public function test_nonzero_version_command_does_not_prove_component_is_absent(): void
    {
        $results = $this->successfulResults();
        $results['mariadb_version'] = new InventoryCommandResult(
            'mariadb_version',
            'permission denied',
            1
        );

        $client = new FakeInventorySshClient($results);

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($result->facts['database']['running']);

        $this->assertArrayNotHasKey('type', $result->facts['database']);
        $this->assertArrayNotHasKey('installed', $result->facts['database']);
        $this->assertArrayNotHasKey('version', $result->facts['database']);

        $this->assertSame(
            'compliant',
            $this->checkStatus($result->inventory, 'database_running')
        );

        $this->assertSame(
            'unknown',
            $this->checkStatus($result->inventory, 'database_version')
        );
        $this->assertSame(
            'nonzero_exit',
            $result->operations['mariadb_version']['status']
        );
    }

    public function test_redis_version_failure_preserves_service_status_without_claiming_installation(): void
    {
        $results = $this->successfulResults();
        $results['redis_version'] = new InventoryCommandResult(
            'redis_version',
            'permission denied',
            1
        );

        $client = new FakeInventorySshClient($results);

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($result->facts['cache']['running']);
        $this->assertArrayNotHasKey('type', $result->facts['cache']);
        $this->assertArrayNotHasKey('installed', $result->facts['cache']);
        $this->assertArrayNotHasKey('version', $result->facts['cache']);

        $this->assertSame(
            'compliant',
            $this->checkStatus($result->inventory, 'cache_running')
        );
        $this->assertSame(
            'unknown',
            $this->checkStatus($result->inventory, 'cache_version')
        );
    }

    public function test_openlitespeed_version_failure_preserves_service_status_without_claiming_installation(): void
    {
        $results = $this->successfulResults();
        $results['openlitespeed_version'] = new InventoryCommandResult(
            'openlitespeed_version',
            'permission denied',
            1
        );

        $client = new FakeInventorySshClient($results);

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($result->facts['web_server']['running']);
        $this->assertArrayNotHasKey('type', $result->facts['web_server']);
        $this->assertArrayNotHasKey('installed', $result->facts['web_server']);
        $this->assertArrayNotHasKey('version', $result->facts['web_server']);

        $this->assertSame(
            'compliant',
            $this->checkStatus($result->inventory, 'web_server_running')
        );
        $this->assertSame(
            'unknown',
            $this->checkStatus($result->inventory, 'web_server_version')
        );
    }

    public function test_inactive_service_is_reported_as_not_running(): void
    {
        $results = $this->successfulResults();
        $results['redis_status'] = new InventoryCommandResult(
            'redis_status',
            "inactive\n",
            3
        );

        $client = new FakeInventorySshClient($results);

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertFalse($result->facts['cache']['running']);
    }

    public function test_transport_failure_stops_collection_and_skips_remaining_operations(): void
    {
        $client = new FakeInventorySshClient(
            $this->successfulResults(),
            [],
            ['php_lsapi_version']
        );

        $collector = new InventoryCollector(
            new InventoryCommandSet(),
            app(ServerInventoryService::class),
        );

        $result = $collector->collect($client);

        $this->assertTrue($client->disconnected);
        $this->assertTrue($result->transportFailed);
        $this->assertSame(
            ['os_release',
             'openlitespeed_status', 'openlitespeed_version', 'php_cli_version',
             'php_lsapi_version'],
            $client->executed
        );
        $this->assertSame(
            'failed',
            $result->operations['php_lsapi_version']['status']
        );
        $this->assertSame(
            'skipped',
            $result->operations['php_lsapi_extensions']['status']
        );
    }
    private function checkStatus(array $inventory, string $key): ?string
    {
        foreach ($inventory['checks'] as $check) {
            if ($check['key'] === $key) {
                return $check['status'];
            }
        }

        return null;
    }
}

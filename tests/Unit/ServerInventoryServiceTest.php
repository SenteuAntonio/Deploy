<?php

namespace Tests\Unit;

use App\Services\Deployment\ServerInventoryService;
use InvalidArgumentException;
use Tests\TestCase;

class ServerInventoryServiceTest extends TestCase
{
    private function validFacts(): array
    {
        return [
            'operating_system' => [
                'family' => 'ubuntu',
                'version' => '24.04',
            ],
            'web_server' => [
                'type' => 'openlitespeed',
                'installed' => true,
                'running' => true,
                'version' => '1.9.4',
            ],
            'php' => [
                'lsapi' => [
                    'version' => '8.3.36',
                    'runtime' => 'lsapi',
                    'extensions' => [
                        'bcmath', 'ctype', 'curl', 'dom', 'fileinfo',
                        'filter', 'hash', 'mbstring', 'openssl', 'pdo',
                        'pdo_mysql', 'session', 'tokenizer', 'xml', 'zip',
                    ],
                    'ioncube_installed' => false,
                ],
                'cli' => [
                    'version' => '8.3.6',
                ],
            ],
            'database' => [
                'type' => 'mariadb',
                'installed' => true,
                'running' => true,
                'version' => '10.11.19',
            ],
            'cache' => [
                'type' => 'redis',
                'installed' => true,
                'running' => true,
                'version' => '7.0.15',
            ],
            'composer' => [
                'installed' => true,
                'version' => '2.8.0',
            ],
        ];
    }

    public function test_empty_inventory_is_incomplete(): void
    {
        $result = app(ServerInventoryService::class)->inspect([]);

        $this->assertSame('incomplete', $result['status']);
        $this->assertSame(33, $result['summary']['total']);
        $this->assertGreaterThan(0, $result['summary']['unknown']);
    }

    public function test_incompatible_operating_system_is_reported(): void
    {
        $facts = $this->validFacts();
        $facts['operating_system']['version'] = '22.04';

        $result = app(ServerInventoryService::class)->inspect($facts);

        $this->assertSame('incompatible', $result['status']);
        $this->assertSame('incompatible', $this->checkStatus(
            $result,
            'operating_system'
        ));
    }

    public function test_known_outdated_component_requires_update(): void
    {
        $facts = $this->validFacts();
        $facts['database']['version'] = '10.5.0';

        $result = app(ServerInventoryService::class)->inspect($facts);

        $this->assertSame('needs_update', $result['status']);
        $this->assertSame('needs_update', $this->checkStatus(
            $result,
            'database_version'
        ));
    }

    public function test_missing_optional_extensions_do_not_block_compliance(): void
    {
        $result = app(ServerInventoryService::class)->inspect(
            $this->validFacts()
        );

        $this->assertSame('compliant', $result['status']);
        $this->assertSame(0, $result['summary']['needs_update']);
        $this->assertSame(0, $result['summary']['unknown']);
        $this->assertSame(2, $result['summary']['optional_missing']);
    }

    public function test_missing_extension_inventory_is_reported_as_unknown(): void
    {
        $facts = $this->validFacts();
        unset($facts['php']['lsapi']['extensions']);

        $result = app(ServerInventoryService::class)->inspect($facts);

        $this->assertSame('incomplete', $result['status']);
        $this->assertSame('unknown', $this->checkStatus(
            $result,
            'php_extension_bcmath'
        ));
        $this->assertSame('unknown', $this->checkStatus(
            $result,
            'optional_php_extension_intl'
        ));
    }

    public function test_explicitly_empty_extension_inventory_reports_required_extensions_missing(): void
    {
        $facts = $this->validFacts();
        $facts['php']['lsapi']['extensions'] = [];

        $result = app(ServerInventoryService::class)->inspect($facts);

        $this->assertSame('needs_update', $result['status']);
        $this->assertSame('needs_update', $this->checkStatus(
            $result,
            'php_extension_bcmath'
        ));
        $this->assertSame('optional', $this->checkStatus(
            $result,
            'optional_php_extension_intl'
        ));
    }

    public function test_unknown_inventory_takes_priority_over_known_updates(): void
    {
        $facts = $this->validFacts();

        $facts['database']['version'] = '10.5.0';
        unset($facts['php']['lsapi']['extensions']);

        $result = app(ServerInventoryService::class)->inspect($facts);

        $this->assertSame('incomplete', $result['status']);
        $this->assertSame('needs_update', $this->checkStatus(
            $result,
            'database_version'
        ));
        $this->assertSame('unknown', $this->checkStatus(
            $result,
            'php_extension_bcmath'
        ));
    }

    public function test_unknown_profile_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ServerInventoryService::class)->inspect([], 'unknown-profile');
    }

    private function checkStatus(array $result, string $key): ?string
    {
        foreach ($result['checks'] as $check) {
            if ($check['key'] === $key) {
                return $check['status'];
            }
        }

        return null;
    }
}

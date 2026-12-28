<?php

namespace App\Services\Deployment\Ssh;

use App\Services\Deployment\ServerInventoryService;
use Throwable;

final class InventoryCollector
{
    public function __construct(
        private readonly InventoryCommandSet $commands,
        private readonly ServerInventoryService $inventoryService,
    ) {}

    public function collect(
        InventorySshClient $ssh,
        ?string $profileName = null
    ): InventoryCollectionResult {
        $outputs = [];
        $diagnostics = [];
        $transportFailed = false;

        $operations = $this->commands->operations();

        try {
            foreach ($operations as $index => $operation) {
                try {
                    $result = $ssh->execute($operation);

                    $outputs[$operation] = $result->output;

                    $diagnostics[$operation] = [
                        'status' => $result->succeeded() === true
                            ? 'success'
                            : ($result->commandTimedOut()
                                ? 'timeout'
                                : 'nonzero_exit'),
                        'exit_status' => $result->exitStatus,
                    ];
                } catch (InventoryConnectionException) {
                    $outputs[$operation] = null;

                    $diagnostics[$operation] = [
                        'status' => 'failed',
                        'exit_status' => null,
                    ];

                    $transportFailed = true;

                    foreach (array_slice($operations, $index + 1) as $remaining) {
                        $outputs[$remaining] = null;

                        $diagnostics[$remaining] = [
                            'status' => 'skipped',
                            'exit_status' => null,
                        ];
                    }

                    break;
                } catch (Throwable) {
                    $outputs[$operation] = null;

                    $diagnostics[$operation] = [
                        'status' => 'failed',
                        'exit_status' => null,
                    ];
                }
            }
        } finally {
            $ssh->disconnect();
        }

        $facts = $this->buildFacts($outputs);

        return new InventoryCollectionResult(
            facts: $facts,
            operations: $diagnostics,
            inventory: $this->inventoryService->inspect(
                $facts,
                $profileName
            ),
            transportFailed: $transportFailed,
        );
    }
    private function buildFacts(array $outputs): array
    {
        $facts = [];

        // Operating system.
        if (is_string($output = $outputs['os_release'] ?? null)) {
            $release = $this->parseOsRelease($output);

            if ($release !== []) {
                $facts['operating_system'] = $release;
            }
        }

        // OpenLiteSpeed.
        $webVersion = $this->extractVersion(
            $outputs['openlitespeed_version'] ?? null,
            [
                '/(?:OpenLiteSpeed|LiteSpeed)[\/\s]+v?(\d+(?:\.\d+){1,3})/i',
                '/version\s*[:=]?\s*v?(\d+(?:\.\d+){1,3})/i',
            ]
        );

        $webRunning = $this->parseServiceStatus(
            $outputs['openlitespeed_status'] ?? null
        );

        if ($webRunning !== null) {
            $facts['web_server']['running'] = $webRunning;
        }

        if ($webVersion !== null) {
            $facts['web_server']['type'] = 'openlitespeed';
            $facts['web_server']['installed'] = true;
            $facts['web_server']['version'] = $webVersion;
        }

        // PHP LSAPI.
        $lsapiVersion = $this->extractVersion(
            $outputs['php_lsapi_version'] ?? null,
            ['/PHP\s+(\d+\.\d+(?:\.\d+){0,2})/i']
        );

        $extensionsOutput = $outputs['php_lsapi_extensions'] ?? null;
        $extensions = is_string($extensionsOutput)
            ? $this->parsePhpExtensions($extensionsOutput)
            : null;

        if ($lsapiVersion !== null || $extensions !== null) {
            $facts['php']['lsapi'] = [
                'version' => $lsapiVersion,
                'runtime' => $lsapiVersion !== null ? 'lsapi' : null,
            ];

            if ($extensions !== null) {
                $facts['php']['lsapi']['extensions'] = $extensions;
                $facts['php']['lsapi']['ioncube_installed'] =
                    in_array('ioncube_loader', $extensions, true);
            }
        }

        // PHP CLI is deliberately independent of LSAPI.
        $cliVersion = $this->extractVersion(
            $outputs['php_cli_version'] ?? null,
            ['/PHP\s+(\d+\.\d+(?:\.\d+){0,2})/i']
        );

        if ($cliVersion !== null) {
            $facts['php']['cli'] = [
                'version' => $cliVersion,
            ];
        }

        // MariaDB.
        $databaseVersion = $this->extractVersion(
            $outputs['mariadb_version'] ?? null,
            [
                '/Distrib\s+(\d+\.\d+(?:\.\d+){0,2})/i',
                '/from\s+(\d+\.\d+(?:\.\d+){0,2})-MariaDB/i',
                '/MariaDB\s+(\d+\.\d+(?:\.\d+){0,2})/i',
            ]
        );

        $databaseRunning = $this->parseServiceStatus(
            $outputs['mariadb_status'] ?? null
        );

        if ($databaseRunning !== null) {
            $facts['database']['running'] = $databaseRunning;
        }

        if ($databaseVersion !== null) {
            $facts['database']['type'] = 'mariadb';
            $facts['database']['installed'] = true;
            $facts['database']['version'] = $databaseVersion;
        }

        // Redis.
        $redisVersion = $this->extractVersion(
            $outputs['redis_version'] ?? null,
            [
                '/Redis server v=(\d+\.\d+(?:\.\d+){0,2})/i',
                '/redis-server\s+(\d+\.\d+(?:\.\d+){0,2})/i',
            ]
        );

        $redisRunning = $this->parseServiceStatus(
            $outputs['redis_status'] ?? null
        );

        if ($redisRunning !== null) {
            $facts['cache']['running'] = $redisRunning;
        }

        if ($redisVersion !== null) {
            $facts['cache']['type'] = 'redis';
            $facts['cache']['installed'] = true;
            $facts['cache']['version'] = $redisVersion;
        }

        // Composer.
        $composerVersion = $this->extractVersion(
            $outputs['composer_version'] ?? null,
            ['/Composer version\s+(\d+\.\d+(?:\.\d+){0,2})/i']
        );

        if ($composerVersion !== null) {
            $facts['composer'] = [
                'installed' => true,
                'version' => $composerVersion,
            ];
        }

        return $facts;
    }

    private function parseOsRelease(string $output): array
    {
        $values = [];

        foreach (preg_split('/\r?\n/', $output) as $line) {
            if (preg_match('/^(ID|VERSION_ID)=(.*)$/', trim($line), $match)) {
                $values[$match[1]] = trim($match[2], " \t\n\r\0\x0B\"'");
            }
        }

        if (! isset($values['ID'], $values['VERSION_ID'])) {
            return [];
        }

        return [
            'family' => strtolower($values['ID']),
            'version' => $values['VERSION_ID'],
        ];
    }

    private function parsePhpExtensions(string $output): array
    {
        $extensions = [];
        $inModuleSection = false;

        foreach (preg_split('/\r?\n/', $output) as $line) {
            $line = trim($line);

            if ($line === '[PHP Modules]' || $line === '[Zend Modules]') {
                $inModuleSection = true;
                continue;
            }

            if ($line === '' || ! $inModuleSection) {
                continue;
            }

            if (preg_match('/^[A-Za-z0-9_]+$/', $line)) {
                $extensions[] = strtolower($line);
            }
        }

        return array_values(array_unique($extensions));
    }

    private function parseServiceStatus(?string $output): ?bool
    {
        if ($output === null) {
            return null;
        }

        return match (strtolower(trim($output))) {
            'active' => true,
            'inactive', 'failed' => false,
            default => null,
        };
    }

    private function extractVersion(
        ?string $output,
        array $patterns
    ): ?string {
        if ($output === null) {
            return null;
        }

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $output, $matches) === 1) {
                return $matches[1];
            }
        }

        return null;
    }
}

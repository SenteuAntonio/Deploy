<?php

namespace App\Services\Deployment;

use InvalidArgumentException;

class ServerInventoryService
{
    /**
     * Evaluate supplied server facts against a deployment profile.
     *
     * Read-only: this service does not execute commands,
     * connect to servers or modify configurations.
     */
    public function inspect(array $facts, ?string $profileName = null): array
    {
        $profileName ??= config('deployment.default_profile');

        $profiles = config('deployment.profiles', []);
        $profile = $profiles[$profileName] ?? null;

        if (! is_array($profile)) {
            throw new InvalidArgumentException(
                "Unknown deployment profile: {$profileName}"
            );
        }

        $checks = [];

        // Operating system compatibility.
        $os = $facts['operating_system'] ?? [];

        $this->check(
            $checks,
            'operating_system',
            'Operating system',
            ($os['family'] ?? null) === $profile['operating_system']['family']
                && ($os['version'] ?? null) === $profile['operating_system']['version'],
            'incompatible',
            'The target operating system does not match the selected profile.',
            isset($os['family'], $os['version'])
        );

        // Web server installation, health and version.
        $webServer = $facts['web_server'] ?? [];

        $this->check(
            $checks,
            'web_server',
            'Web server',
            ($webServer['type'] ?? null) === $profile['web_server']['type']
                && ($webServer['installed'] ?? null) === true,
            'needs_update',
            'The required web server is missing or does not match the profile.',
            isset($webServer['type'], $webServer['installed'])
        );

        $this->check(
            $checks,
            'web_server_running',
            'Web server service health',
            ($webServer['running'] ?? null) === true,
            'needs_update',
            'The web server is not running.',
            array_key_exists('running', $webServer)
        );

        $this->checkMinimumVersion(
            $checks,
            'web_server_version',
            'OpenLiteSpeed version',
            $webServer['version'] ?? null,
            $profile['web_server']['minimum_version'] ?? null
        );

        // PHP web runtime. CLI facts are deliberately not used here.
        $php = $facts['php'] ?? [];
        $lsapi = $php['lsapi'] ?? [];

        $this->check(
            $checks,
            'php_version',
            'PHP LSAPI version',
            $this->versionMatchesMajorMinor(
                $lsapi['version'] ?? null,
                $profile['php']['version']
            ),
            'needs_update',
            'The PHP LSAPI version does not match the profile.',
            isset($lsapi['version'])
        );

        $this->checkMinimumVersion(
            $checks,
            'php_minimum_version',
            'PHP LSAPI minimum version',
            $lsapi['version'] ?? null,
            $profile['php']['minimum_version'] ?? null
        );

        $this->check(
            $checks,
            'php_runtime',
            'PHP runtime',
            ($lsapi['runtime'] ?? null) === $profile['php']['runtime'],
            'needs_update',
            'The required PHP LSAPI runtime is missing or does not match.',
            isset($lsapi['runtime'])
        );

        // Only evaluate extension presence when the inventory actually collected it.
        $extensionsKnown = array_key_exists('extensions', $lsapi)
            && is_array($lsapi['extensions']);

        $installedExtensions = $extensionsKnown
            ? $lsapi['extensions']
            : [];

        foreach ($profile['php']['extensions'] as $extension) {
            $this->check(
                $checks,
                "php_extension_{$extension}",
                "PHP LSAPI extension: {$extension}",
                in_array($extension, $installedExtensions, true),
                'needs_update',
                "Required PHP LSAPI extension {$extension} is missing.",
                $extensionsKnown
            );
        }

        foreach ($profile['php']['optional_extensions'] ?? [] as $extension) {
            $this->check(
                $checks,
                "optional_php_extension_{$extension}",
                "Optional PHP LSAPI extension: {$extension}",
                in_array($extension, $installedExtensions, true),
                'optional',
                "Optional PHP LSAPI extension {$extension} is not installed.",
                $extensionsKnown
            );
        }

        // CLI PHP is reported separately, never used as proof of LSAPI.
        $cli = $php['cli'] ?? [];

        $this->check(
            $checks,
            'php_cli_version',
            'PHP CLI version',
            $this->versionMatchesMajorMinor(
                $cli['version'] ?? null,
                $profile['php']['version']
            ),
            'needs_update',
            'PHP CLI is missing or does not match the selected PHP version.',
            isset($cli['version'])
        );

        // Database installation, health and version.
        $database = $facts['database'] ?? [];

        $this->check(
            $checks,
            'database',
            'Database',
            ($database['type'] ?? null) === $profile['database']['type']
                && ($database['installed'] ?? null) === true,
            'needs_update',
            'The required database server is missing or does not match.',
            isset($database['type'], $database['installed'])
        );

        $this->check(
            $checks,
            'database_running',
            'Database service health',
            ($database['running'] ?? null) === true,
            'needs_update',
            'The database service is not running.',
            array_key_exists('running', $database)
        );

        $this->checkMinimumVersion(
            $checks,
            'database_version',
            'MariaDB version',
            $database['version'] ?? null,
            $profile['database']['minimum_version'] ?? null
        );

        // Redis installation, health and version.
        $cache = $facts['cache'] ?? [];

        $this->check(
            $checks,
            'cache',
            'Cache service',
            ($cache['type'] ?? null) === $profile['cache']['type']
                && ($cache['installed'] ?? null) === true,
            'needs_update',
            'The required cache service is missing or does not match.',
            isset($cache['type'], $cache['installed'])
        );

        $this->check(
            $checks,
            'cache_running',
            'Cache service health',
            ($cache['running'] ?? null) === true,
            'needs_update',
            'The cache service is not running.',
            array_key_exists('running', $cache)
        );

        $this->checkMinimumVersion(
            $checks,
            'cache_version',
            'Redis version',
            $cache['version'] ?? null,
            $profile['cache']['minimum_version'] ?? null
        );

        // Composer installation and version.
        $composer = $facts['composer'] ?? [];

        $this->check(
            $checks,
            'composer',
            'Composer',
            ($composer['installed'] ?? null) === true,
            'needs_update',
            'Composer is not available.',
            array_key_exists('installed', $composer)
        );

        $this->checkMinimumVersion(
            $checks,
            'composer_version',
            'Composer version',
            $composer['version'] ?? null,
            $profile['composer']['minimum_version'] ?? null
        );

        // Optional ionCube requirement.
        $ioncubeRequired = $profile['php']['ioncube']['enabled'] ?? false;

        if ($ioncubeRequired) {
            $this->check(
                $checks,
                'ioncube',
                'ionCube Loader',
                ($lsapi['ioncube_installed'] ?? null) === true,
                'needs_update',
                'The selected profile requires ionCube Loader.',
                array_key_exists('ioncube_installed', $lsapi)
            );
        }

        $statuses = array_column($checks, 'status');

        $overallStatus = in_array('incompatible', $statuses, true)
            ? 'incompatible'
            : (in_array('unknown', $statuses, true)
                ? 'incomplete'
                : (in_array('needs_update', $statuses, true)
                    ? 'needs_update'
                    : 'compliant'));

        return [
            'profile' => $profileName,
            'status' => $overallStatus,
            'checked_at' => now()->toIso8601String(),
            'checks' => $checks,
            'summary' => [
                'total' => count($checks),
                'passed' => count(array_filter(
                    $checks,
                    fn (array $check) => $check['status'] === 'compliant'
                )),
                'needs_update' => count(array_filter(
                    $checks,
                    fn (array $check) => $check['status'] === 'needs_update'
                )),
                'incompatible' => count(array_filter(
                    $checks,
                    fn (array $check) => $check['status'] === 'incompatible'
                )),
                'optional_missing' => count(array_filter(
                    $checks,
                    fn (array $check) => $check['status'] === 'optional'
                )),
                'unknown' => count(array_filter(
                    $checks,
                    fn (array $check) => $check['status'] === 'unknown'
                )),
            ],
        ];
    }

    private function checkMinimumVersion(
        array &$checks,
        string $key,
        string $label,
        ?string $installedVersion,
        ?string $minimumVersion
    ): void {
        $known = $installedVersion !== null
            && $minimumVersion !== null
            && preg_match('/^\d+(?:\.\d+){1,3}$/', $installedVersion) === 1;

        $passed = $known
            && version_compare($installedVersion, $minimumVersion, '>=');

        $this->check(
            $checks,
            $key,
            $label,
            $passed,
            'needs_update',
            $known
                ? "{$label} is below the required version {$minimumVersion}."
                : "{$label} could not be verified.",
            $known
        );
    }

    private function versionMatchesMajorMinor(
        ?string $installedVersion,
        string $requiredVersion
    ): bool {
        if ($installedVersion === null) {
            return false;
        }

        return preg_match('/^\d+\.\d+(?:\.\d+)?/', $installedVersion) === 1
            && version_compare(
                $installedVersion,
                $requiredVersion . '.0',
                '>='
            )
            && version_compare(
                $installedVersion,
                $requiredVersion . '.999999',
                '<='
            );
    }

    private function check(
        array &$checks,
        string $key,
        string $label,
        bool $passed,
        string $failureStatus,
        string $message,
        bool $known = true
    ): void {
        $status = ! $known
            ? 'unknown'
            : ($passed ? 'compliant' : $failureStatus);

        $checks[] = [
            'key' => $key,
            'label' => $label,
            'status' => $status,
            'message' => $status === 'compliant' ? null : $message,
        ];
    }
}

<?php

namespace App\Services\Deployment\Ssh;

interface SshHostKeyDiscoverer
{
    public function discover(
        string $host,
        int $port = 22,
        int $connectTimeout = 10
    ): string;
}

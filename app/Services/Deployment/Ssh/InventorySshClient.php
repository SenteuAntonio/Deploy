<?php

namespace App\Services\Deployment\Ssh;

interface InventorySshClient
{
    public function execute(string $operation): InventoryCommandResult;

    public function disconnect(): void;
}

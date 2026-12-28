<?php

namespace App\Services\Deployment\Ssh;

final readonly class InventoryCollectionResult
{
    public function __construct(
        public array $facts,
        public array $operations,
        public array $inventory,
        public bool $transportFailed = false,
    ) {}
}

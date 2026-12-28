<?php

namespace App\Services\Deployment\Ssh;

final readonly class InventoryCommandResult
{
    public function __construct(
        public string $operation,
        public string $output,
        public ?int $exitStatus,
    ) {}

    public function succeeded(): ?bool
    {
        return $this->exitStatus === null
            ? null
            : $this->exitStatus === 0;
    }

    public function commandTimedOut(): bool
    {
        return $this->exitStatus === 124
            || $this->exitStatus === 137;
    }
}

<?php

namespace App\Services\Deployment\Ssh;

use RuntimeException;

final class InventoryCommandOutputParser
{
    private const MARKER = '__OXDES_EXIT_STATUS__';

    /**
     * @return array{output: string, exitStatus: int}
     */
    public function parse(string $output): array
    {
        $matched = preg_match(
            '/(?:^|\n)' . self::MARKER . '=([0-9]{1,3})\r?\n?$/',
            $output,
            $matches,
            PREG_OFFSET_CAPTURE
        );

        if ($matched !== 1) {
            throw new RuntimeException(
                'Inventory command returned no valid exit-status marker.'
            );
        }

        $exitStatus = (int) $matches[1][0];

        if ($exitStatus > 255) {
            throw new RuntimeException(
                'Inventory command returned an invalid exit status.'
            );
        }

        $markerOffset = $matches[0][1];

        return [
            'output' => substr($output, 0, $markerOffset),
            'exitStatus' => $exitStatus,
        ];
    }
}

<?php

namespace Tests\Unit;

use App\Services\Deployment\Ssh\InventoryCommandOutputParser;
use RuntimeException;
use Tests\TestCase;

class InventoryCommandOutputParserTest extends TestCase
{
    private InventoryCommandOutputParser $parser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->parser = new InventoryCommandOutputParser();
    }

    public function test_parses_successful_command_and_preserves_output(): void
    {
        $result = $this->parser->parse(
            "Ubuntu 24.04\nVERSION_ID=\"24.04\"\n"
            . "__OXDES_EXIT_STATUS__=0\n"
        );

        $this->assertSame(
            "Ubuntu 24.04\nVERSION_ID=\"24.04\"",
            $result['output']
        );
        $this->assertSame(0, $result['exitStatus']);
    }

    public function test_parses_nonzero_command_exit_status(): void
    {
        $result = $this->parser->parse(
            "command not found\n__OXDES_EXIT_STATUS__=127\n"
        );

        $this->assertSame("command not found", $result['output']);
        $this->assertSame(127, $result['exitStatus']);
    }

    public function test_parses_timeout_exit_status(): void
    {
        $result = $this->parser->parse(
            "operation timed out\n__OXDES_EXIT_STATUS__=124\n"
        );

        $this->assertSame(124, $result['exitStatus']);
    }

    public function test_rejects_missing_marker(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parse("Ubuntu 24.04\n");
    }

    public function test_rejects_malformed_marker(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parse(
            "Ubuntu 24.04\n__OXDES_EXIT_STATUS__=unknown\n"
        );
    }

    public function test_rejects_exit_status_above_255(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parse(
            "output\n__OXDES_EXIT_STATUS__=256\n"
        );
    }

    public function test_rejects_marker_not_at_end_of_output(): void
    {
        $this->expectException(RuntimeException::class);

        $this->parser->parse(
            "__OXDES_EXIT_STATUS__=0\nunexpected trailing output\n"
        );
    }

    public function test_preserves_empty_command_output(): void
    {
        $result = $this->parser->parse(
            "__OXDES_EXIT_STATUS__=0\n"
        );

        $this->assertSame('', $result['output']);
        $this->assertSame(0, $result['exitStatus']);
    }
}

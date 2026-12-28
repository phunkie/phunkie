<?php

namespace spec\Phunkie;

use Md\Unit\TestCase;
use PHPUnit\Framework\Attributes\Test;

class LoadingSpec extends TestCase
{
    #[Test]
    public function it_loads_without_raising_anything()
    {
        $script = sprintf('require %s; echo _;', var_export(dirname(__DIR__, 2) . '/src/Phunkie/Functions/common.php', true));
        $command = [PHP_BINARY, '-d', 'error_reporting=-1', '-d', 'display_errors=1', '-d', 'log_errors=0', '-r', $script];

        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
        proc_close($process);

        $this->assertEquals('Phunkie@Reserverd@Constant@_', $output);
    }
}

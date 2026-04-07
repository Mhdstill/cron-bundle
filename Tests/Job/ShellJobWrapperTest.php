<?php declare(strict_types=1);

namespace Cron\CronBundle\Tests\Job;

use Cron\CronBundle\Job\ShellJobWrapper;
use PHPUnit\Framework\TestCase;

class ShellJobWrapperTest extends TestCase
{
    public function testSetCommandRunsInProvidedWorkingDirectory(): void
    {
        $workingDirectory = sys_get_temp_dir() . '/cron bundle cwd';
        if (!is_dir($workingDirectory)) {
            mkdir($workingDirectory, 0777, true);
        }
        $expectedWorkingDirectory = realpath($workingDirectory);

        $job = new ShellJobWrapper();
        $job->setCommand('pwd', $workingDirectory);

        $process = $job->getProcess();
        $process->run();

        $this->assertSame(0, $process->getExitCode());
        $this->assertSame($expectedWorkingDirectory, realpath(trim($process->getOutput())));
    }

    public function testSetCommandPreservesQuotedArguments(): void
    {
        $job = new ShellJobWrapper();
        $job->setCommand("printf '%s' 'value with spaces'");

        $process = $job->getProcess();
        $process->run();

        $this->assertSame(0, $process->getExitCode());
        $this->assertSame('value with spaces', $process->getOutput());
    }
}

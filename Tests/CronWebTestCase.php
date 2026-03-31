<?php declare(strict_types=1);

namespace Cron\CronBundle\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Symfony's KernelTestCase::ensureKernelShutdown() boots the kernel again before shutdown,
 * which leaves one extra exception handler registered; PHPUnit then marks tests as risky.
 */
abstract class CronWebTestCase extends WebTestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();
        restore_exception_handler();
    }
}

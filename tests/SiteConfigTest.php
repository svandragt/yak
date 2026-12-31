<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

#[RunTestsInSeparateProcesses]
class SiteConfigTest extends TestCase
{
    public function test_cli_uses_ddev_primary_url_without_a_host(): void
    {
        unset($_SERVER['HTTP_HOST']);
        putenv('DDEV_PRIMARY_URL=https://yak.ddev.site:8443/');

        require dirname(__DIR__) . '/wp-config-site.php';

        $this->assertSame('https://yak.ddev.site:8443', WP_HOME);
        $this->assertSame(WP_HOME . '/content', WP_CONTENT_URL);
    }

    public function test_request_host_takes_precedence_over_ddev(): void
    {
        $_SERVER['HTTP_HOST'] = 'alias.ddev.site';
        putenv('DDEV_PRIMARY_URL=https://yak.ddev.site');

        require dirname(__DIR__) . '/wp-config-site.php';

        $this->assertSame('https://alias.ddev.site', WP_HOME);
    }

    public function test_cli_defaults_to_localhost_without_ddev(): void
    {
        unset($_SERVER['HTTP_HOST']);
        putenv('DDEV_PRIMARY_URL');

        require dirname(__DIR__) . '/wp-config-site.php';

        $this->assertSame('https://localhost', WP_HOME);
        $this->assertSame('https://localhost/content', WP_CONTENT_URL);
    }
}

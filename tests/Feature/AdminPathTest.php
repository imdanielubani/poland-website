<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class AdminPathTest extends TestCase
{
    /** @return array<string, array{0: ?string, 1: string}> */
    public static function paths(): array
    {
        return [
            'default' => [null, 'admin'],
            'private value' => ['rh-console-7f3k9q2m', 'rh-console-7f3k9q2m'],
            'upper case and slashes stripped' => ['/Secure/Area_9/', 'securearea9'],
            'path traversal stripped' => ['../../etc', 'etc'],
            'empty falls back' => ['---', 'admin'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('paths')]
    public function test_admin_path_is_read_from_the_environment_and_sanitised(?string $env, string $expected): void
    {
        $env === null ? putenv('ADMIN_PATH') : putenv("ADMIN_PATH={$env}");

        try {
            $config = require config_path('admin.php');
            $this->assertSame($expected, $config['path']);
        } finally {
            putenv('ADMIN_PATH');
        }
    }

    public function test_every_admin_route_lives_under_the_configured_path(): void
    {
        $prefix = config('admin.path');

        $adminRoutes = collect(Route::getRoutes()->getRoutes())->filter(fn ($r) => str_starts_with((string) $r->getName(), 'admin.'));

        $this->assertNotEmpty($adminRoutes);
        $this->assertTrue($adminRoutes->every(fn ($r) => str_starts_with($r->uri(), $prefix.'/') || $r->uri() === $prefix));
        $this->assertSame(url($prefix.'/login'), route('admin.login'));
    }

    public function test_notification_links_follow_the_admin_route(): void
    {
        $this->assertStringContainsString('/'.config('admin.path').'/enquiries/1', route('admin.enquiries.show', 1));
    }
}

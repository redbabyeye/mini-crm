<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\TestCase;

final class HealthTest extends TestCase
{
    private Kernel $kernel;

    protected function setUp(): void
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $this->kernel = $app->make(Kernel::class);
        $this->kernel->bootstrap();
    }

    protected function tearDown(): void
    {
        restore_error_handler();
        restore_exception_handler();
    }

    public function test_database_is_reachable(): void
    {
        $this->assertSame('pgsql', DB::connection()->getDriverName());
        $response = $this->kernel->handle(Request::create('/api/health'));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(['status' => 'ok'], $response->getData(true));
    }

    public function test_openapi_describes_health_check(): void
    {
        $response = $this->kernel->handle(Request::create('/openapi.json'));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('application/json', $response->headers->get('Content-Type'));
        $this->assertArrayHasKey('/api/health', $response->getData(true)['paths']);
    }
}

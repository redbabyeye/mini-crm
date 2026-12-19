<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\TestCase;

abstract class ApiCase extends TestCase
{
    private Kernel $kernel;

    protected function setUp(): void
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $this->kernel = $app->make(Kernel::class);
        $this->kernel->bootstrap();
        $this->assertSame('mini_crm_test', DB::connection()->getDatabaseName());
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        restore_error_handler();
        restore_exception_handler();
    }

    protected function api(string $method, string $path, array $data = [], string $login = 'anna')
    {
        $request = Request::create('/api/'.$path, $method, [], [], [], [
            'CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json',
            'PHP_AUTH_USER' => $login, 'PHP_AUTH_PW' => 'test-password',
        ], json_encode($data));

        return $this->kernel->handle($request);
    }

    protected function deal(): object
    {
        $client = $this->api('POST', 'clients', $this->client())->getData();

        return $this->api('POST', 'deals', ['client_id' => $client->id, 'title' => 'Каталог', 'amount' => 46000])->getData();
    }

    protected function client(): array
    {
        return ['company' => 'Сосна', 'name' => 'Катя', 'email' => 'mail@example.org'];
    }
}

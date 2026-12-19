<?php

use Illuminate\Foundation\Application;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', then: function () {
        require __DIR__.'/../routes/docs.php';
    })
    ->withMiddleware()
    ->withExceptions()
    ->create();

return $app->useAppPath(dirname(__DIR__).'/src');

<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$view = $app->make('view')->make('layouts.admin', [
    'stats' => [],
    'cashSummary' => [],
    'recentLogs' => [],
    'pendingExpenses' => new Illuminate\Database\Eloquent\Collection(),
]);
echo $view->render();

<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$view = $app->make('view')->make('admin.dashboard', [
    'stats' => [
        'new_messages'=>0,'programs'=>0,'galleries'=>0,'survey_responses'=>0,'documents'=>0,
        'households_menetap'=>0,'households_kontrak'=>0,'expiring_tenancies'=>0,'pending_expenses'=>0
    ],
    'cashSummary' => ['period'=>'2026-12','closing_balance'=>0,'opening_balance'=>0,'is_locked'=>false],
    'recentLogs' => [],
    'pendingExpenses' => new Illuminate\Database\Eloquent\Collection(),
]);
echo $view->render();

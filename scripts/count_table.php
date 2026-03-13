<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$table = $argv[1] ?? 'medicament';
$count = $app['db']->table($table)->count();
echo "$table count: $count\n";

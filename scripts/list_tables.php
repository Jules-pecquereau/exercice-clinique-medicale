<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tables = $app['db']->select("SELECT tablename FROM pg_catalog.pg_tables WHERE schemaname = current_schema()");
foreach ($tables as $t) {
    echo $t->tablename . PHP_EOL;
}

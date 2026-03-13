<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$table = $argv[1] ?? 'medicament';
$rows = $app['db']->table($table)->limit(5)->get();
foreach ($rows as $r) {
    print_r($r);
}
if (empty($rows)) echo "(no rows)\n";

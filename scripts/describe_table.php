<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$table = $argv[1] ?? 'medicament';
$schema = $app['db']->select("SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = ?
    ORDER BY ordinal_position", [$table]);
if (empty($schema)) {
    echo "Table '$table' not found or has no columns." . PHP_EOL;
    exit(1);
}
foreach ($schema as $col) {
    echo $col->column_name . ' — ' . $col->data_type . ' — nullable:' . $col->is_nullable . PHP_EOL;
}

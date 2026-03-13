<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$table = $argv[1] ?? 'medicament';

$rows = Illuminate\Support\Facades\DB::select(
    "SELECT column_name, data_type, character_maximum_length
     FROM information_schema.columns
     WHERE table_name = ?
     ORDER BY ordinal_position",
    [$table]
);

if (empty($rows)) {
    echo "No columns found for table: $table\n";
    exit(0);
}

foreach ($rows as $r) {
    $len = $r->character_maximum_length === null ? 'NULL' : $r->character_maximum_length;
    echo sprintf("%s: %s (%s)\n", $r->column_name, $r->data_type, $len);
}

echo "\n";

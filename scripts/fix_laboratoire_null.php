<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$db = $app['db'];

echo "Setting empty laboratoire values to NULL...\n";
$affected = $db->table('medicament')
    ->whereRaw("COALESCE(NULLIF(TRIM(laboratoire), ''),'') = ''")
    ->update(['laboratoire' => null]);

echo "Updated rows: $affected\n";

?>

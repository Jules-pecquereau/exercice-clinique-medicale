<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$db = $app['db'];

echo "Cleaning existing laboratoire trailing 'Oui'/'Non'...\n";

$before = $db->table('medicament')
    ->whereRaw("laboratoire IS NOT NULL AND (laboratoire ~* '\\s*(Oui|Non)\\s*$')")
    ->count();

// Use regexp_replace to remove trailing Oui/Non and trim
$updated = $db->statement(
    "UPDATE medicament SET laboratoire = trim(regexp_replace(laboratoire, '\\s*(Oui|Non)\\s*$', '', 'i')) WHERE laboratoire IS NOT NULL AND (laboratoire ~* '\\s*(Oui|Non)\\s*$')"
);

$after = $db->table('medicament')
    ->whereRaw("laboratoire IS NOT NULL AND (laboratoire ~* '\\s*(Oui|Non)\\s*$')")
    ->count();

echo "Rows matched before cleanup: $before\n";
echo "Rows still matching after cleanup: $after\n";

// Also set empty strings to NULL
$empties = $db->table('medicament')->whereRaw("COALESCE(NULLIF(TRIM(laboratoire),''),'') = ''")->count();
if ($empties) {
    $db->table('medicament')->whereRaw("COALESCE(NULLIF(TRIM(laboratoire),''),'') = ''")->update(['laboratoire' => null]);
    echo "Converted $empties empty laboratoire values to NULL\n";
}

echo "Done.\n";

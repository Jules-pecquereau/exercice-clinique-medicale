<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "--- Schemas ---\n";
    $schemas = DB::select("SELECT schema_name FROM information_schema.schemata");
    foreach ($schemas as $s) {
        echo $s->schema_name . "\n";
    }

    echo "\n--- Tables in 'Reference' ---\n";
    $tablesRef = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'Reference'");
    foreach ($tablesRef as $t) {
        echo $t->table_name . "\n";
    }

    echo "\n--- Tables in 'Patient' ---\n";
    $tablesPat = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'Patient'");
    foreach ($tablesPat as $t) {
        echo $t->table_name . "\n";
    }

    echo "\n--- Checking Consultation Schemas ---\n";
    $consultSchemas = DB::select("SELECT schema_name FROM information_schema.schemata WHERE schema_name LIKE 'Consultation_%'");
    foreach ($consultSchemas as $s) {
        echo "Schema: " . $s->schema_name . "\n";
        $tables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = ?", [$s->schema_name]);
        foreach ($tables as $t) {
            echo "  - " . $t->table_name . "\n";
        }
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}

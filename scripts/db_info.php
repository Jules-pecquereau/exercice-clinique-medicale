<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$config = $app['config'];
echo "default connection: " . $config->get('database.default') . PHP_EOL;
echo "connections.pgsql: \n";
print_r($config->get('database.connections.pgsql'));
echo "env vars: \n";
echo 'DB_CONNECTION='.getenv('DB_CONNECTION').PHP_EOL;
echo 'DB_HOST='.getenv('DB_HOST').PHP_EOL;
echo 'DB_DATABASE='.getenv('DB_DATABASE').PHP_EOL;
echo 'DB_USERNAME='.getenv('DB_USERNAME').PHP_EOL;
echo 'DB_PASSWORD='.getenv('DB_PASSWORD').PHP_EOL;

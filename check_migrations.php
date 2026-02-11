<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $migrations = DB::table('migrations')->get();
    foreach ($migrations as $m) {
        echo $m->migration . ' - ' . $m->batch . PHP_EOL;
    }
} catch (\Exception $e) {
    echo $e->getMessage();
}

<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = new App\Services\KuitansiWordService();
$path = $service->pastikanTemplateTersedia();
echo "Generated template at: " . $path . "\n";
echo "Filesize: " . filesize($path) . " bytes\n";


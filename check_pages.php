<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo 'Pages count: ' . App\Models\Page::count() . PHP_EOL;
foreach(App\Models\Page::all() as $p) {
    echo $p->id . ': ' . $p->title . PHP_EOL;
}
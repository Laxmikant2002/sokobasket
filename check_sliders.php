<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach(App\Models\Slider::all() as $slider) {
    echo $slider->id . ': ' . ($slider->hasMedia('slider') ? 'HAS MEDIA' : 'NO MEDIA') . ' - URL: ' . $slider->image_url . PHP_EOL;
}
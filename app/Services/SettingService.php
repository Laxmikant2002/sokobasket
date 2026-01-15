<?php

namespace App\Services;

use Smartisan\Settings\Facades\Settings;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function list(): array
    {
        return Cache::remember('settings.all', 300, function () {
            $array = [];
            $array = array_merge($array, Settings::group('company')->all());
            $array = array_merge($array, Settings::group('site')->all());
            $array = array_merge($array, Settings::group('shipping_setup')->all());
            $array = array_merge($array, Settings::group('theme')->all());
            $array = array_merge($array, Settings::group('otp')->all());
            $array = array_merge($array, Settings::group('social_media')->all());
            $array = array_merge($array, Settings::group('notification')->all());
            return array_merge($array, Settings::group('cookies')->all());
        });
    }
}

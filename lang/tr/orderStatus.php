<?php

use App\Enums\OrderStatus;

return [
    OrderStatus::PENDING    => 'Beklemede',
    OrderStatus::CONFIRMED  => 'Onaylandı',
    OrderStatus::ON_THE_WAY => 'Yolda',
    OrderStatus::DELIVERED  => 'Teslim Edildi',
    OrderStatus::CANCELED   => 'İptal Edildi',
    OrderStatus::REJECTED   => 'Reddedildi',
];

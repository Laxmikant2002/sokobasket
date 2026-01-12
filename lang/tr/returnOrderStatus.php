<?php

use App\Enums\ReturnOrderStatus;

return [
    ReturnOrderStatus::PENDING  => 'Beklemede',
    ReturnOrderStatus::ACCEPT   => 'Kabul Edildi',
    ReturnOrderStatus::REJECTED => 'Reddedildi',
];

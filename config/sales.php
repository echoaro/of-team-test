<?php

return [

    'shifts' => [
        ['id' => 1, 'name' => 'Shift 1', 'start' => '05:00', 'end' => '13:00'],
        ['id' => 2, 'name' => 'Shift 2', 'start' => '13:00', 'end' => '21:00'],
        ['id' => 3, 'name' => 'Shift 3', 'start' => '21:00', 'end' => '05:00'],
    ],

    'report_days' => 30,

    'sync' => [
        'interval_minutes' => 15,
        'backfill_days' => 30,
        'overlap_minutes' => 60,
        'accounts_refresh_minutes' => 60,
    ],

];

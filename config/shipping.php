<?php

return [
    'rates' => [
        'same_city' => [
            'cost' => 10000,
            'min_days' => 1,
            'max_days' => 2,
            'label' => '1-2 hari',
        ],
        'same_province' => [
            'cost' => 15000,
            'min_days' => 2,
            'max_days' => 3,
            'label' => '2-3 hari',
        ],
        'different_province' => [
            'cost' => 25000,
            'min_days' => 3,
            'max_days' => 5,
            'label' => '3-5 hari',
        ],
    ],
];

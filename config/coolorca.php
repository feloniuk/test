<?php

return [



    'is_demo' => env('IS_DEMO', false),
    'company_name' => env('COMPANY_NAME', 'CoolOrca.com, Inc.'),
    'brand' => env('BRAND', 'CoolOrca'),

    /* The application version */
    'version' => env('CoolOrca_VERSION', '1.0.0'),

    /**
     * Thumbnail path
     *
     * Note:If you want to change the thumbnail_dir name,
     * You must change dir name from public/uploads/[old thumbnail directory name]
     * */
    'thumbnail_dir' => 'sizes',




    'setup_company' => '2020',
    'dflt_currencies' => [
        'column' => 'id',
        'values' => [2,3,4]
    ]
];

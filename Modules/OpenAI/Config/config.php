<?php

return [
    'name' => 'OpenAI',
    'alias' => 'openai',
    'logo' => 'Modules/OpenAI/Resources/assets/thumbnail.png',
    // Stripe addon settings

    'options' => [
        ['label' => __('Settings'), 'type' => 'modal', 'url' => 'openai.edit'],
        ['label' => __('OpenAI Documentation'), 'target' => '_blank', 'url' => 'https://platform.openai.com/docs/guides/rate-limits/usage-tiers?context=tier-free'],
        ['label' => __('Get API Key'), 'target' => '_blank', 'url' => 'https://platform.openai.com/api-keys']
    ],
    'validation' => [
        'rules' => [
            'openapikey' => 'required',
            'sandbox' => 'required',
        ],
        'attributes' => [
            'secretKey' => __('API keys'),
            'sandbox' => 'Please specify sandbox enabled/disabled.'
        ]
    ],
    'fields' => [
        'openapikey' => [
            'label' => __('Open API keys'),
            'type' => 'text-no-secret',
            'required' => true
        ],
        'openapi_model' => [
            'label' => __('Chat Gpt model'),
            'type' => 'text-no-secret',
            'required' => true,
            'placeholder' => 'text-davinci-003'
        ],
        'openai_delay' => [
            'label' => __('Delay between API requests (microseconds)'),
            'type' => 'text-no-secret',
            'required' => true,
            'placeholder' => 20000000
        ],
        'instruction' => [
            'label' => __('Instruction'),
            'type' => 'textarea',
        ],
        'sandbox' => [
            'label' => __('Sandbox'),
            'type' => 'select',
            'required' => true,
            'options' => [
                'Enabled' => 1,
                'Disabled' =>  0
            ]
        ],
        'status' => [
            'label' => __('Status'),
            'type' => 'select',
            'required' => true,
            'options' => [
                'Active' => 1,
                'Inactive' => 0
            ]
        ],

    ],

    'store_route' => 'openai.store',

];

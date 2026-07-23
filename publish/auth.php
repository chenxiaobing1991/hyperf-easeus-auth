<?php

use function Hyperf\Support\env;

return [
    'guard' => env('AUTH_SSO_GUARD', 'default'),// 默认 guard 名称
    'app_key' => env('AUTH_SSO_APP_KEY', ''),// 全局应用密钥
    'version' => env('AUTH_SSO_VERSION', 'v2'),// 全局 API 版本 (v1 / v2)
    'alias' => [],//驱动别名映射
    'guards' => [
        'default' => [
            'driver' => null,
            'address' => env('AUTH_SSO_ADDRESS', 'http://127.0.0.1'),
        ],
    ],
];

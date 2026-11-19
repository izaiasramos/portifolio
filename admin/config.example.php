<?php

declare(strict_types=1);

return [
    'app' => [
        'base_url' => 'https://www.izaiasbessa.com.br',
        'timezone' => 'America/Sao_Paulo',
        'session_name' => 'izaias_blog_admin',
        'trust_proxy' => false,
    ],
    'database' => [
        'host' => 'mysqlxx.seudominio.com.br',
        'port' => 3306,
        'name' => 'seu_banco',
        'user' => 'seu_usuario',
        'password' => 'troque-esta-senha',
        'charset' => 'utf8mb4',
    ],
    'site' => [
        'author_name' => 'Izaias Ramos',
        'author_url' => 'https://www.izaiasbessa.com.br/',
        'site_name' => 'Izaias Ramos Dev',
        'default_social_image' => 'https://www.izaiasbessa.com.br/assets/img/og-izaias-bessa-dev.jpg',
        'gtm_id' => 'GTM-M8SWJWWD',
        'whatsapp_number' => '5511998110569',
    ],
    'security' => [
        'login_max_attempts' => 5,
        'login_window_minutes' => 15,
        'session_idle_minutes' => 60,
        'upload_max_bytes' => 5 * 1024 * 1024,
        'require_https' => true,
    ],
];

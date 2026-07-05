<?php

return [
    'host' => '127.0.0.1',
    'database' => 'dashboard',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'persistent' => false,
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];

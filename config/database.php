<?php
/**
 * Database Configuration
 * SMARTFIX - School Maintenance Reporting System
 */

return [
    'mysql' => [
        'driver'   => 'mysql',
        'host'     => 'localhost',
        'port'     => 3306,
        'database' => 'smartfix',
        'username' => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],
    'pgsql' => [
        'driver'   => 'pgsql',
        'host'     => 'localhost',
        'port'     => 5432,
        'database' => 'smartfix',
        'username' => 'postgres',
        'password' => 'postgres',
        'charset'  => 'utf8',
    ]
];

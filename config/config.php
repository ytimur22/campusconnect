<?php
// Database connection settings for local development.
// Override via environment variables if you prefer.
return [
    'db_host' => getenv('CC_DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('CC_DB_PORT') ?: '3306',
    'db_name' => getenv('CC_DB_NAME') ?: 'campusconnect',
    'db_user' => getenv('CC_DB_USER') ?: 'root',
    'db_pass' => getenv('CC_DB_PASS') ?: 'Root1234!',
];

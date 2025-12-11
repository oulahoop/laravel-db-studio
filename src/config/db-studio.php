<?php

return [
    // Enable or disable DB Studio
    'enabled' => env('DB_STUDIO_ENABLED', true),

    // Middleware to apply to all DB Studio routes
    'middleware' => ['web'],

    // Tables to exclude from the interface
    'excluded_tables' => [
        'migrations',
        'password_resets',
        'password_reset_tokens',
        'personal_access_tokens',
    ],

    // Allow editing data (set to false for read-only mode)
    'allow_edit' => env('DB_STUDIO_ALLOW_EDIT', true),

    // Allow deleting data
    'allow_delete' => env('DB_STUDIO_ALLOW_DELETE', true),

    // Allow custom SQL queries
    'allow_custom_queries' => env('DB_STUDIO_ALLOW_QUERIES', true),

    // Number of rows per page
    'per_page' => 50,

    // Theme: 'light', 'dark', or 'auto'
    'theme' => env('DB_STUDIO_THEME', 'auto'),
];
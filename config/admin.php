<?php

return [
    /*
    | URL path of the administration area (one segment, e.g. "rh-console-7f3k9q2m").
    | Set ADMIN_PATH in .env to a private value so the sign-in page cannot be guessed;
    | any other characters are stripped and an empty value falls back to "admin".
    */
    'path' => trim((string) preg_replace('/[^a-z0-9-]/', '', strtolower((string) env('ADMIN_PATH', 'admin'))), '-') ?: 'admin',

    // Administrators are signed out after this many minutes without activity.
    'idle_timeout_minutes' => (int) env('ADMIN_IDLE_TIMEOUT', 30),

    // Minimum password length for administrator accounts.
    'password_min' => 14,

    // Sidebar: [label, route name, permission]. Items whose route is not registered are hidden.
    'navigation' => [
        'Overview' => [
            ['Dashboard', 'admin.dashboard', 'dashboard.view'],
        ],
        'Content' => [
            ['Pages', 'admin.pages.index', 'pages.manage'],
            ['Business activities', 'admin.activities.index', 'activities.manage'],
            ['Projects', 'admin.projects.index', 'projects.manage'],
            ['Articles', 'admin.articles.index', 'articles.manage'],
            ['Categories', 'admin.categories.index', 'articles.manage'],
            ['Media library', 'admin.media.index', 'media.manage'],
        ],
        'Communication' => [
            ['Enquiries', 'admin.enquiries.index', 'enquiries.view'],
        ],
        'Careers' => [
            ['Vacancies', 'admin.vacancies.index', 'careers.manage'],
            ['Applications', 'admin.applications.index', 'applications.view'],
        ],
        'System' => [
            ['Administrators', 'admin.users.index', 'users.manage'],
            ['Audit log', 'admin.audit.index', 'audit.view'],
            ['Settings', 'admin.settings.edit', 'settings.manage'],
        ],
    ],
];

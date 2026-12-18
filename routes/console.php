<?php

use Illuminate\Support\Facades\Schedule;

/*
| Scheduled tasks. Production runs `php artisan schedule:run` every minute from cron
| (see docs/HOSTBEAK_DEPLOYMENT.md).
*/

// GDPR storage limitation: delete enquiries, applications (with CVs) and audit entries past retention.
Schedule::command('ravhold:prune-personal-data')->dailyAt('03:15')->withoutOverlapping()->onOneServer();

// Expired password reset tokens.
Schedule::command('auth:clear-resets')->daily();

// Send queued mail (enquiry and application notifications) on hosting without a queue daemon.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping();

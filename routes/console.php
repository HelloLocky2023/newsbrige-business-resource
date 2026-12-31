<?php

use App\Models\AdminUser;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Set (or reset) the admin password without ever putting the value on the
 * command line, in a log, or in the repository. Intended for first-install
 * provisioning: `printf '%s' "$PASSWORD" | php artisan admin:password`.
 * When attached to a terminal it prompts with hidden input instead.
 */
Artisan::command('admin:password {--email=admin@newsbrige.com}', function () {
    $email = (string) $this->option('email');

    $password = (function_exists('stream_isatty') && stream_isatty(STDIN))
        ? (string) $this->secret('New admin password')
        : trim((string) stream_get_contents(STDIN));

    if (mb_strlen($password) < 12) {
        $this->error('A password of at least 12 characters is required (nothing was changed).');
        return 1;
    }

    $user = AdminUser::where('email', $email)->first();
    if (! $user) {
        $this->error('No admin account matches that email (nothing was changed).');
        return 1;
    }

    $user->forceFill([
        'password' => Hash::make($password),
        'status' => 'ACTIVE',
    ])->save();

    $this->info('Admin password updated for '.$email.'. The value was not displayed or logged.');
    return 0;
})->purpose('Set the admin password from stdin or hidden prompt (never exposed in logs)');

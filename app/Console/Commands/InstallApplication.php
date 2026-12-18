<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Paystack;
use App\Models\Settings;
use App\Models\SettingsCont;
use App\Models\TermsPrivacy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class InstallApplication extends Command
{
    protected $signature = 'app:install';

    protected $description = 'Create the initial site settings and administrator account';

    public function handle()
    {
        foreach (['admins', 'settings', 'settings_conts', 'paystacks', 'terms_privacies'] as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("The {$table} table is missing. Run php artisan migrate --force first.");
                return 1;
            }
        }

        $siteName = trim((string) $this->ask('Website name'));
        while ($siteName === '') {
            $this->error('Website name is required.');
            $siteName = trim((string) $this->ask('Website name'));
        }

        $siteUrl = trim((string) $this->ask('Public website URL', config('app.url')));
        while (!filter_var($siteUrl, FILTER_VALIDATE_URL) || !in_array(parse_url($siteUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
            $this->error('Enter a valid public HTTP or HTTPS URL.');
            $siteUrl = trim((string) $this->ask('Public website URL', config('app.url')));
        }

        $adminData = null;
        if (Admin::query()->count() === 0) {
            $firstName = trim((string) $this->ask('Administrator first name'));
            while ($firstName === '') {
                $this->error('First name is required.');
                $firstName = trim((string) $this->ask('Administrator first name'));
            }

            $lastName = trim((string) $this->ask('Administrator last name'));
            while ($lastName === '') {
                $this->error('Last name is required.');
                $lastName = trim((string) $this->ask('Administrator last name'));
            }

            $email = trim((string) $this->ask('Administrator email'));
            while (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error('Enter a valid email address.');
                $email = trim((string) $this->ask('Administrator email'));
            }

            do {
                $password = (string) $this->secret('Administrator password (at least 12 characters)');
                $confirmation = (string) $this->secret('Confirm administrator password');
                if (strlen($password) < 12 || $password !== $confirmation) {
                    $this->error('Passwords must match and be at least 12 characters long.');
                }
            } while (strlen($password) < 12 || $password !== $confirmation);

            $adminData = [
                'firstName' => $firstName,
                'lastName' => $lastName,
                'email' => $email,
                'password' => Hash::make($password),
                'status' => 'active',
                'acnt_type_active' => 'active',
                'type' => 'Super Admin',
                'dashboard_style' => 'dark',
            ];
        } else {
            $this->info('An administrator account already exists; no new administrator will be created.');
        }

        DB::transaction(function () use ($siteName, $siteUrl, $adminData) {
            $settings = Settings::query()->firstOrNew(['id' => 1]);
            if (!$settings->exists) {
                $settings->forceFill([
                    'site_name' => $siteName,
                    'site_title' => $siteName,
                    'site_address' => $siteUrl,
                    'contact_email' => $adminData['email'] ?? null,
                    'emailfrom' => $adminData['email'] ?? null,
                    'emailfromname' => $siteName,
                    'timezone' => config('app.timezone', 'UTC'),
                    'install_type' => 'Main-Domain',
                    'theme' => 'dashly',
                    'website_theme' => 'blue.css',
                    'usertheme' => 'light',
                    'modules' => [],
                ]);
                $settings->save();
            }

            foreach ([SettingsCont::class, Paystack::class] as $model) {
                $record = $model::query()->firstOrNew(['id' => 1]);
                if (!$record->exists) {
                    $record->forceFill(['id' => 1]);
                    $record->save();
                }
            }

            $terms = TermsPrivacy::query()->firstOrNew(['id' => 1]);
            if (!$terms->exists) {
                $terms->forceFill(['id' => 1, 'description' => '', 'useterms' => 'yes']);
                $terms->save();
            }

            if ($adminData && Admin::query()->count() === 0) {
                (new Admin())->forceFill($adminData)->save();
            }
        });

        $this->info('Initial site settings and administrator account are ready.');
        $this->line('Sign in at ' . rtrim($siteUrl, '/') . '/adminlogin/remedylogin');

        return 0;
    }
}

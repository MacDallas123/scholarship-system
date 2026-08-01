<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;
use App\Services\AnalyticsService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind AnalyticsService as singleton
        $this->app->singleton(AnalyticsService::class, function ($app) {
            return new AnalyticsService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Set default string length for older MySQL versions
        Schema::defaultStringLength(191);

        // Share global settings with all views
        view()->composer('*', function ($view) {
            try {
                $globalSettings = cache()->remember('global_settings', 3600, function () {
                    if (Schema::hasTable('settings')) {
                        return Setting::pluck('value', 'key')->toArray();
                    }
                    return [];
                });
                $view->with('globalSettings', $globalSettings);
            } catch (\Exception $e) {
                $view->with('globalSettings', []);
            }
        });

        // Configure mail for production
        if ($this->app->environment('production')) {
            $this->configureProductionMail();
        }
    }

    /**
     * Configure production mail settings from database.
     */
    protected function configureProductionMail(): void
    {
        try {
            if (Schema::hasTable('settings')) {
                $settings = Setting::whereIn('key', [
                    'mail_driver', 'mail_host', 'mail_port', 'mail_username',
                    'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name'
                ])->pluck('value', 'key')->toArray();

                if (!empty($settings['mail_driver'])) {
                    config([
                        'mail.default' => $settings['mail_driver'],
                        'mail.mailers.smtp.host' => $settings['mail_host'] ?? config('mail.mailers.smtp.host'),
                        'mail.mailers.smtp.port' => $settings['mail_port'] ?? config('mail.mailers.smtp.port'),
                        'mail.mailers.smtp.username' => $settings['mail_username'] ?? config('mail.mailers.smtp.username'),
                        'mail.mailers.smtp.password' => $settings['mail_password'] ?? config('mail.mailers.smtp.password'),
                        'mail.mailers.smtp.encryption' => $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption'),
                        'mail.from.address' => $settings['mail_from_address'] ?? config('mail.from.address'),
                        'mail.from.name' => $settings['mail_from_name'] ?? config('mail.from.name'),
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Silently fail - use .env defaults
        }
    }
}


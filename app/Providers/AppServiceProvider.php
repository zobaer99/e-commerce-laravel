<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(TranslationServiceProvider::class);

        // Register langs service for languages
        $this->app->singleton('langs', function ($app) {
            try {
                return \Modules\Language\Entities\Language::where('status', 1)->get();
            } catch (\Exception $e) {
                return collect(); // Return empty collection if table doesn't exist
            }
        });

        // Register currencies service for currencies
        $this->app->singleton('currencies', function ($app) {
            try {
                return \Modules\GeneralSetting\Entities\Currency::where('status', 1)->get();
            } catch (\Exception $e) {
                return collect(); // Return empty collection if table doesn't exist
            }
        });

        // Register general_setting service
        $this->app->singleton('general_setting', function ($app) {
            try {
                return \Modules\GeneralSetting\Entities\GeneralSetting::first();
            } catch (\Exception $e) {
                // Return a default object with required properties
                return (object) [
                    'language_code' => 'en',
                    'currency_code' => 'USD',
                    'country_name' => 'United States'
                ];
            }
        });

        // Register user_currency service
        $this->app->singleton('user_currency', function ($app) {
            try {
                return \Modules\GeneralSetting\Entities\Currency::where('code', 'USD')->first();
            } catch (\Exception $e) {
                // Return a default currency object
                return (object) [
                    'id' => 1,
                    'name' => 'US Dollar',
                    'code' => 'USD',
                    'symbol' => '$',
                    'exchange_rate' => 1.00,
                    'symbol_position' => 'before',
                    'thousands_separator' => ',',
                    'decimal_separator' => '.',
                    'status' => 1
                ];
            }
        });

        // Register theme service
        $this->app->singleton('theme', function ($app) {
            try {
                return \Modules\Appearance\Entities\Theme::where('status', 1)->first();
            } catch (\Exception $e) {
                // Return a default theme object
                return (object) [
                    'id' => 1,
                    'name' => 'Default',
                    'folder_path' => 'default',
                    'status' => 1
                ];
            }
        });

        // Register current_lang service
        $this->app->singleton('current_lang', function ($app) {
            try {
                return \Modules\Language\Entities\Language::where('code', 'en')->first();
            } catch (\Exception $e) {
                // Return a default language object
                return (object) [
                    'id' => 1,
                    'name' => 'English',
                    'native' => 'English',
                    'code' => 'en',
                    'rtl' => 0,
                    'status' => 1
                ];
            }
        });

        // Register business_settings service
        $this->app->singleton('business_settings', function ($app) {
            try {
                return \Modules\GeneralSetting\Entities\BusinessSetting::all();
            } catch (\Exception $e) {
                // Return an empty collection if database is not available
                return collect([]);
            }
        });

        // Register dashboard_setup service
        $this->app->singleton('dashboard_setup', function ($app) {
            try {
                return \Modules\Setup\Entities\DashboardSetup::all();
            } catch (\Exception $e) {
                // Return an empty collection if database is not available
                return collect([]);
            }
        });

        // Register permission_list service
        $this->app->singleton('permission_list', function ($app) {
            try {
                return \Modules\RolePermission\Entities\Role::with('permissions')->get();
            } catch (\Exception $e) {
                // Return an empty collection if database is not available
                return collect([]);
            }
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!Collection::hasMacro('paginate')) {

            Collection::macro('paginate',
                function ($perPage = 15, $page = null, $options = []) {
                $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
                return (new LengthAwarePaginator(
                    $this->forPage($page, $perPage), $this->count(), $perPage, $page, $options))
                    ->withPath('');
            });
        }

        if (!app()->runningInConsole() && config('app.force_https')) {
            URL::forceScheme('https');
        }


        Schema::defaultStringLength(191);


        Validator::extend('check_unique_phone', function($attribute, $value, $parameters, $validator) {
            if (is_numeric($value)) {
              $data=User::where('phone',$value)->first();
              if($data){
                return false;
               }
                return true;
            }
            return true;

        });



    }
}

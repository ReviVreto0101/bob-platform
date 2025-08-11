<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\BusinessNotification;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Redirect;
use App\Services\CdnService;
use App\Services\DOCdnService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (app()->environment('production')) {
            $this->app['request']->server->set('HTTPS', true);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Blade::if('auth', function () {
            return Sentinel::check();
        });

        Gate::define('check_accessibility', function (User $user = null, $urlName) {

            if (Sentinel::check()) {
                if (!empty($urlName) && Sentinel::hasAccess($urlName)) {

                    return true;
                }
            }

            return false;
        });


        Blade::if('guest', function () {
            return !Sentinel::check();
        });

        Blade::directive('user', function () {
            return "<?php echo Sentinel::check() ? Sentinel::getUser()->id : null; ?>";
        });


        Gate::define('check_bussines_accessibility', function (User $user = null, $urlName) {
            if (Sentinel::check()) {

                $userData = Sentinel::getUser();

                if ($userData->inRole('business')) {
                    $businessUserPermission = \DB::table('business_users')
                        ->where('user_id', $userData->id)
                        ->value('permissions');

                    if ($businessUserPermission) {

                        $permissions = json_decode($businessUserPermission, true);


                        if (!empty($permissions[$urlName]) && $permissions[$urlName] === true) {
                            return true;
                        }
                    }
                }
            }


            return false;
        });


        Blade::directive('notify', function ($expression) {
            return "<?php foreach(session('notify', []) as \$notify): ?>
                    <div class=\"alert alert-<?= \$notify[0] ?>\"><?= \$notify[1] ?></div>
                <?php endforeach; ?>";
        });

        $this->app->bind(CdnService::class, DOCdnService::class);

        $viewShare['emptyMessage'] = 'No data';
        view()->share($viewShare);


        view()->composer('admin.layouts.partials.notifications', function ($view) {

            $view->with([
                'adminNotifications' => AdminNotification::where('read_status', 0)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('read_status', 0)->count(),
            ]);
        });

        view()->composer('admin.layouts.partials.notifications', function ($view) {

            $view->with([
                'adminNotifications' => AdminNotification::where('read_status', 0)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('read_status', 0)->count(),
            ]);
        });

        view()->composer('business.layouts.partials.notifications', function ($view) {

            $view->with([
                'notifications' => BusinessNotification::where('read_status', 0)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'notificationsCount' => BusinessNotification::where('read_status', 0)->count(),
            ]);
        });
    }
}

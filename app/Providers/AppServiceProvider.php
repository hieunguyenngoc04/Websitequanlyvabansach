<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share settings with all views
        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('settings')) {
                    $settings = Setting::all()->pluck('value', 'key');
                } else {
                    $settings = collect([]);
                }

                if (Schema::hasTable('orders')) {
                    $pendingOrdersCount = Order::where('status', 'pending')->count();
                } else {
                    $pendingOrdersCount = 0;
                }

                if (Schema::hasTable('reviews')) {
                    $unreadReviewsCount = Review::where('is_read', false)->count();
                } else {
                    $unreadReviewsCount = 0;
                }
            } catch (\Exception $e) {
                $settings = collect([]);
                $pendingOrdersCount = 0;
                $unreadReviewsCount = 0;
            }
            $view->with([
                'settings' => $settings,
                'pendingOrdersCount' => $pendingOrdersCount,
                'unreadReviewsCount' => $unreadReviewsCount
            ]);
        });
    }
}

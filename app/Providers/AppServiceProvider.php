<?php

namespace App\Providers;

use App\Models\RefDictionary;
use App\Models\RefDictionaryGroup;
use App\Models\RefDictionaryItem;
use App\Observers\RefDictionaryCacheObserver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        // Глобальная переменная версии ассетов для Blade-шаблонов.
        // Использование: {{ $assetVersion }} или {{ asset_version() }}
        View::share('assetVersion', fn (string $base = '1.0') => asset_version($base));
        RefDictionary::observe(RefDictionaryCacheObserver::class);
        RefDictionaryItem::observe(RefDictionaryCacheObserver::class);
        RefDictionaryGroup::observe(RefDictionaryCacheObserver::class);

        // Папка для картинок новостей (лента Дзен): создаётся при старте.
        if (! Storage::disk('public')->exists('news-feed')) {
            Storage::disk('public')->makeDirectory('news-feed');
        }

        // Счётчик непрочитанных уведомлений для шапки ЛК (колокольчик).
        View::composer('layouts.nexus.partials.topbar', function ($view) {
            $count = 0;
            if (Auth::check()) {
                $now = now()->toIso8601String();
                $count = Auth::user()->notifications()
                    ->whereNull('read_at')
                    ->where(function ($q) use ($now) {
                        $q->whereNull('data->expires_at')->orWhere('data->expires_at', '>', $now);
                    })
                    ->count();
            }
            $view->with('unreadNotificationsCount', $count);
        });
    }
}

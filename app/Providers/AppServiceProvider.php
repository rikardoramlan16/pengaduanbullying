<?php

namespace App\Providers;

use App\Models\Pengaduan;
use App\Models\Pengaturan;
use App\Models\Pesan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('pengaturan')) {
                    $view->with('appSettings', Pengaturan::pluck('value', 'key'));
                } else {
                    $view->with('appSettings', collect());
                }
            } catch (Throwable) {
                $view->with('appSettings', collect());
            }
        });

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();

            if (! $user) {
                return;
            }

            $data = [
                'layoutNotifications' => $user->notifikasi()->take(6)->get(),
                'layoutUnreadNotifications' => $user->notifikasi()->whereNull('dibaca_at')->count(),
                'layoutUnreadMessages' => Pesan::where('receiver_id', $user->id)->whereNull('dibaca_at')->count(),
                'layoutGuruNew' => 0,
                'layoutUrgent' => 0,
                'layoutPending' => 0,
            ];

            if ($user->isGuruBk()) {
                $data['layoutGuruNew'] = Pengaduan::visibleTo($user)->where('status', Pengaduan::STATUS_MENUNGGU)->count();
                $data['layoutUrgent'] = Pengaduan::visibleTo($user)->urgent()->count();
            } elseif ($user->isAdmin()) {
                $data['layoutUrgent'] = Pengaduan::urgent()->count();
                $data['layoutPending'] = Pengaduan::whereIn('status', [
                    Pengaduan::STATUS_MENUNGGU,
                    Pengaduan::STATUS_DITINJAU,
                ])->count();
            }

            $view->with($data);
        });
    }
}

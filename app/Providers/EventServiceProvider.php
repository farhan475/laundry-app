<?php

namespace App\Providers;

// ==========================================================
// == 1. IMPORT SEMUA MODEL & OBSERVER YANG AKAN DIDAFTARKAN ==
// ==========================================================
use App\Models\Outlet;
use App\Observers\OutletObserver;
// use App\Models\Paket; // <-- Tambahkan ini nanti
// use App\Observers\PaketObserver; // <-- Tambahkan ini nanti

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        // ===============================================
        // == 2. DAFTARKAN OBSERVER ANDA DI SINI ==
        // ===============================================
        Outlet::observe(OutletObserver::class);
        // Paket::observe(PaketObserver::class); // <-- Tambahkan ini nanti
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
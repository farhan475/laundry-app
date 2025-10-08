<?php

namespace App\Observers;

use App\Models\Outlet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Jangan lupa import Log

class OutletObserver
{
    /**
     * Handle the Outlet "created" event.
     */
    public function created(Outlet $outlet): void
    {
        // Catat log saat outlet baru dibuat
        $userName = Auth::user()->nama ?? 'Sistem';
        Log::info("[OUTLET DIBUAT] Nama: {$outlet->nama}, Dibuat oleh: {$userName}");
    }

    /**
     * Handle the Outlet "updated" event.
     */
    public function updated(Outlet $outlet): void
    {
        // Catat log saat data outlet diubah
        $userName = Auth::user()->nama ?? 'Sistem';
        Log::info("[OUTLET DIUPDATE] ID: {$outlet->id}, Nama: {$outlet->nama}, Diupdate oleh: {$userName}");
    }

    /**
     * Handle the Outlet "deleted" event.
     */
    public function deleted(Outlet $outlet): void
    {
        // Catat log saat data outlet dihapus
        $userName = Auth::user()->nama ?? 'Sistem';
        Log::info("[OUTLET DIHAPUS] ID: {$outlet->id}, Nama: {$outlet->nama}, Dihapus oleh: {$userName}");
    }
}
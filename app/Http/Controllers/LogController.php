<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'action'   => ['nullable', 'in:create,update,delete,custom'],
            'per_page' => ['nullable', 'integer', 'min:5', 'max:100'],
        ]);

        $perPage = $validated['per_page'] ?? 10;

        $logs = ActivityLog::query()
            ->when($validated['action'] ?? null, fn($q, $a) => $q->where('action', $a))
            ->when($validated['q'] ?? null, function ($q) use ($validated) {
                $k = $validated['q'];
                $q->where(function ($x) use ($k) {
                    $x->where('message', 'like', "%{$k}%")
                        ->orWhere('ip', 'like', "%{$k}%")
                        ->orWhere('user_agent', 'like', "%{$k}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('aktivitas.index', compact('logs', 'validated'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show($log)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($log)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $log)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($log)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Flat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class FlatManagementController extends Controller
{
    /**
     * Display Visual Occupancy Matrix & Flat Catalog
     */
    public function index(Request $request): View
    {
        $query = Flat::with(['residents', 'vehicles']);

        if ($request->filled('block')) {
            $query->where('block', $request->block);
        }

        if ($request->filled('status')) {
            $query->where('occupancy_status', $request->status);
        }

        $flats = $query->orderBy('block')->orderBy('floor')->orderBy('flat_number')->get();
        $blocks = Flat::select('block')->distinct()->orderBy('block')->pluck('block');

        // Group by block and floor for interactive visual layout
        $flatsByBlock = $flats->groupBy('block');

        return view('admin.flats.index', compact('flats', 'blocks', 'flatsByBlock'));
    }

    /**
     * Store new Flat
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'block' => ['required', 'string', 'max:50'],
            'floor' => ['required', 'integer', 'min:0', 'max:50'],
            'flat_number' => ['required', 'string', 'max:20', 'unique:flats,flat_number'],
            'type' => ['required', 'string', 'max:50'],
            'square_feet' => ['required', 'integer', 'min:100'],
            'occupancy_status' => ['required', 'in:vacant,owner_occupied,tenant_occupied'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'owner_phone' => ['nullable', 'string', 'max:50'],
            'owner_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $flat = Flat::create($validated);

        AuditLog::log('create_flat', 'flats', $flat->id, "Created flat {$flat->flat_number} ({$flat->block})");

        return back()->with('success', "Flat {$flat->flat_number} added successfully.");
    }

    /**
     * Update Flat details
     */
    public function update(Request $request, Flat $flat): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'square_feet' => ['required', 'integer', 'min:100'],
            'occupancy_status' => ['required', 'in:vacant,owner_occupied,tenant_occupied'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'owner_phone' => ['nullable', 'string', 'max:50'],
            'owner_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $flat->update($validated);

        AuditLog::log('update_flat', 'flats', $flat->id, "Updated flat {$flat->flat_number}");

        return back()->with('success', "Flat {$flat->flat_number} details updated.");
    }

    /**
     * Quick Onboard resident to flat
     */
    public function onboardResident(Request $request, Flat $flat): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:50'],
            'resident_type' => ['required', 'in:owner,tenant'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?? 'password123'),
            'role' => 'resident',
            'phone' => $validated['phone'],
            'flat_id' => $flat->id,
            'resident_type' => $validated['resident_type'],
            'is_active' => true,
        ]);

        $flat->update([
            'occupancy_status' => $validated['resident_type'] === 'tenant' ? 'tenant_occupied' : 'owner_occupied',
            'owner_name' => $validated['resident_type'] === 'owner' ? $validated['name'] : $flat->owner_name,
            'owner_phone' => $validated['resident_type'] === 'owner' ? $validated['phone'] : $flat->owner_phone,
            'owner_email' => $validated['resident_type'] === 'owner' ? $validated['email'] : $flat->owner_email,
        ]);

        AuditLog::log('onboard_resident', 'residents', $user->id, "Onboarded {$user->name} to {$flat->flat_number}");

        return back()->with('success', "Resident {$user->name} onboarded to Flat {$flat->flat_number}.");
    }

    /**
     * Residents Directory view
     */
    public function residents(Request $request): View
    {
        $query = User::with(['flat', 'vehicles', 'familyMembers'])
            ->where('role', 'resident');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhereHas('flat', function ($fq) use ($s) {
                        $fq->where('flat_number', 'like', "%{$s}%");
                    });
            });
        }

        $residents = $query->paginate(15);
        $flats = Flat::orderBy('block')->orderBy('flat_number')->get();

        return view('admin.flats.residents', compact('residents', 'flats'));
    }
}

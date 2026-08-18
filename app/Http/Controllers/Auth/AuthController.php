<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FamilyMember;
use App\Models\Flat;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login view with quick demo switcher
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Process standard login
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact the society administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            AuditLog::log('login', 'auth', $user->id, "User {$user->name} logged in.");

            return $this->redirectByRole($user)->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log out user
     */
    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($userId) {
            AuditLog::log('logout', 'auth', $userId, 'User logged out.');
        }

        return redirect()->route('login')->with('info', 'You have been logged out.');
    }

    /**
     * Switch profile / role for authenticated session
     */
    public function switchProfile(string $role): RedirectResponse
    {
        $targetUser = User::where('role', $role)->where('is_active', true)->first();

        if (! $targetUser) {
            return back()->with('error', "No active account found for role: {$role}");
        }

        Auth::login($targetUser);
        request()->session()->regenerate();

        AuditLog::log('switch_profile', 'auth', $targetUser->id, "Switched profile to {$role} ({$targetUser->name})");

        return $this->redirectByRole($targetUser)->with('success', "Switched profile to {$targetUser->name} ({$targetUser->role})");
    }

    /**
     * View and manage user profile
     */
    public function profile(): View
    {
        $user = Auth::user()->load(['flat', 'vehicles', 'familyMembers']);
        $flats = Flat::orderBy('block')->orderBy('flat_number')->get();

        return view('auth.profile', compact('user', 'flats'));
    }

    /**
     * Update user profile information
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:5120'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->emergency_contact = $validated['emergency_contact'];

        if ($request->hasFile('avatar')) {
            $avatarFile = $request->file('avatar');
            $uploadPath = public_path('uploads/avatars');

            if (! file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $fileName = 'avatar_'.$user->id.'_'.time().'.'.$avatarFile->getClientOriginalExtension();
            $avatarFile->move($uploadPath, $fileName);
            $user->avatar = 'uploads/avatars/'.$fileName;
        }

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        AuditLog::log('update_profile', 'residents', $user->id, "Profile updated by {$user->name}");

        return back()->with('success', 'Profile details and picture updated successfully.');
    }

    /**
     * Add a vehicle to resident's profile
     */
    public function addVehicle(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'vehicle_type' => ['required', 'in:car,bike,ev,other'],
            'vehicle_number' => ['required', 'string', 'max:50'],
            'make_model' => ['nullable', 'string', 'max:100'],
            'parking_slot' => ['nullable', 'string', 'max:50'],
        ]);

        $user->vehicles()->create([
            'flat_id' => $user->flat_id,
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_number' => strtoupper($validated['vehicle_number']),
            'make_model' => $validated['make_model'],
            'parking_slot' => $validated['parking_slot'],
        ]);

        return back()->with('success', 'Vehicle registered successfully.');
    }

    /**
     * Delete vehicle
     */
    public function deleteVehicle(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $vehicle->delete();

        return back()->with('success', 'Vehicle removed.');
    }

    /**
     * Add a family member / co-occupant
     */
    public function addFamilyMember(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'relation' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $user->familyMembers()->create([
            'flat_id' => $user->flat_id,
            'name' => $validated['name'],
            'relation' => $validated['relation'],
            'phone' => $validated['phone'],
        ]);

        return back()->with('success', 'Family member registered.');
    }

    /**
     * Delete family member
     */
    public function deleteFamilyMember(FamilyMember $member): RedirectResponse
    {
        if ($member->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $member->delete();

        return back()->with('success', 'Family member record removed.');
    }

    /**
     * Role-based redirection helper
     */
    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'security' => redirect()->route('security.terminal'),
            'staff' => redirect()->route('admin.helpdesk'),
            default => redirect()->route('resident.dashboard'),
        };
    }
}

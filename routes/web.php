<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BillingEngineController;
use App\Http\Controllers\Admin\EmergencyManagementController;
use App\Http\Controllers\Admin\FlatManagementController;
use App\Http\Controllers\Admin\HelpdeskRoutingController;
use App\Http\Controllers\Admin\NoticePollController;
use App\Http\Controllers\Admin\SecuritySupervisionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Resident\AmenityBookingController;
use App\Http\Controllers\Resident\CommunityController;
use App\Http\Controllers\Resident\HelpdeskPortalController;
use App\Http\Controllers\Resident\MaintenanceController;
use App\Http\Controllers\Resident\ResidentDashboardController;
use App\Http\Controllers\Resident\VisitorPassController;
use App\Http\Controllers\Security\GateTerminalController;
use App\Http\Controllers\Security\PassVerificationController;
use App\Http\Controllers\Security\VisitorLogController;
use Illuminate\Support\Facades\Route;

// Public & Authentication Routes
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'security' => redirect()->route('security.terminal'),
            'staff' => redirect()->route('admin.helpdesk'),
            default => redirect()->route('resident.dashboard'),
        };
    }

    return redirect()->route('login');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated User Profile & Common Directory
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/vehicles', [AuthController::class, 'addVehicle'])->name('profile.vehicles.add');
    Route::delete('/profile/vehicles/{vehicle}', [AuthController::class, 'deleteVehicle'])->name('profile.vehicles.delete');
    Route::post('/profile/family', [AuthController::class, 'addFamilyMember'])->name('profile.family.add');
    Route::delete('/profile/family/{member}', [AuthController::class, 'deleteFamilyMember'])->name('profile.family.delete');

    // Society-Wide Emergency Siren Broadcast Trigger
    Route::post('/emergency/siren', [EmergencyManagementController::class, 'triggerSiren'])->name('emergency.siren.trigger');
    Route::get('/guidelines', [CommunityController::class, 'guidelines'])->name('society.guidelines');
    Route::get('/switch-profile/{role}', [AuthController::class, 'switchProfile'])->name('profile.switch');
});

// Admin & Staff Portal Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Flats & Resident Management
    Route::get('/flats', [FlatManagementController::class, 'index'])->name('flats');
    Route::post('/flats', [FlatManagementController::class, 'store'])->name('flats.store');
    Route::put('/flats/{flat}', [FlatManagementController::class, 'update'])->name('flats.update');
    Route::post('/flats/{flat}/onboard', [FlatManagementController::class, 'onboardResident'])->name('flats.onboard');
    Route::get('/residents', [FlatManagementController::class, 'residents'])->name('residents');

    // Billing Engine
    Route::get('/billing', [BillingEngineController::class, 'index'])->name('billing');
    Route::post('/billing/generate', [BillingEngineController::class, 'generateMonthly'])->name('billing.generate');
    Route::post('/billing/payment/{invoice}', [BillingEngineController::class, 'recordPayment'])->name('billing.payment');
    Route::post('/billing/penalties', [BillingEngineController::class, 'applyPenalties'])->name('billing.penalties');

    // Helpdesk & Tickets
    Route::get('/helpdesk', [HelpdeskRoutingController::class, 'index'])->name('helpdesk');
    Route::post('/helpdesk/{complaint}/assign', [HelpdeskRoutingController::class, 'assign'])->name('helpdesk.assign');
    Route::post('/helpdesk/{complaint}/status', [HelpdeskRoutingController::class, 'updateStatus'])->name('helpdesk.status');

    // Security Gate Supervision & Logs
    Route::get('/security-logs', [SecuritySupervisionController::class, 'index'])->name('security.logs');

    // Notice Board & Polls
    Route::get('/notices', [NoticePollController::class, 'notices'])->name('notices');
    Route::post('/notices', [NoticePollController::class, 'storeNotice'])->name('notices.store');
    Route::delete('/notices/{notice}', [NoticePollController::class, 'deleteNotice'])->name('notices.delete');
    Route::get('/polls', [NoticePollController::class, 'polls'])->name('polls');
    Route::post('/polls', [NoticePollController::class, 'storePoll'])->name('polls.store');
    Route::post('/polls/{poll}/toggle', [NoticePollController::class, 'togglePoll'])->name('polls.toggle');

    // Emergency Control Room
    Route::get('/emergency', [EmergencyManagementController::class, 'index'])->name('emergency');
    Route::post('/emergency/contacts', [EmergencyManagementController::class, 'storeContact'])->name('emergency.contacts.store');
    Route::delete('/emergency/contacts/{contact}', [EmergencyManagementController::class, 'deleteContact'])->name('emergency.contacts.delete');
    Route::post('/emergency/{alert}/resolve', [EmergencyManagementController::class, 'resolveAlert'])->name('emergency.resolve');
});

// Resident Portal Routes
Route::prefix('resident')->name('resident.')->middleware(['auth', 'role:resident,admin'])->group(function () {
    Route::get('/dashboard', [ResidentDashboardController::class, 'index'])->name('dashboard');

    // Maintenance Invoicing & Payments
    Route::get('/invoices', [MaintenanceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [MaintenanceController::class, 'show'])->name('invoices.show');
    Route::post('/invoices/{invoice}/pay', [MaintenanceController::class, 'simulatePayment'])->name('invoices.pay');
    Route::get('/invoices/{invoice}/receipt', [MaintenanceController::class, 'receipt'])->name('invoices.receipt');

    // Visitor Passes & QR Pre-approvals
    Route::get('/passes', [VisitorPassController::class, 'index'])->name('passes.index');
    Route::get('/passes/create', [VisitorPassController::class, 'create'])->name('passes.create');
    Route::post('/passes', [VisitorPassController::class, 'store'])->name('passes.store');
    Route::get('/passes/{pass}', [VisitorPassController::class, 'show'])->name('passes.show');
    Route::post('/passes/{pass}/cancel', [VisitorPassController::class, 'cancel'])->name('passes.cancel');

    // Helpdesk & Complaints
    Route::get('/complaints', [HelpdeskPortalController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [HelpdeskPortalController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [HelpdeskPortalController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{complaint}', [HelpdeskPortalController::class, 'show'])->name('complaints.show');

    // Amenity & Facility Bookings
    Route::get('/amenities', [AmenityBookingController::class, 'index'])->name('amenities.index');
    Route::post('/amenities/book', [AmenityBookingController::class, 'book'])->name('amenities.book');
    Route::post('/amenities/{booking}/cancel', [AmenityBookingController::class, 'cancel'])->name('amenities.cancel');

    // Community Notices, Guidelines, and Polls
    Route::get('/notices', [CommunityController::class, 'notices'])->name('notices');
    Route::get('/guidelines', [CommunityController::class, 'guidelines'])->name('guidelines');
    Route::get('/polls', [CommunityController::class, 'polls'])->name('polls');
    Route::post('/polls/{poll}/vote', [CommunityController::class, 'vote'])->name('polls.vote');
});

// Security Personnel Gate Management Routes
Route::prefix('security')->name('security.')->middleware(['auth', 'role:security,admin'])->group(function () {
    Route::get('/terminal', [GateTerminalController::class, 'terminal'])->name('terminal');
    Route::post('/emergency', [GateTerminalController::class, 'emergencyTrigger'])->name('emergency.trigger');

    // Fast Pass Verification (<2s target) & Check-in
    Route::get('/verify', [PassVerificationController::class, 'index'])->name('verify');
    Route::post('/verify/lookup', [PassVerificationController::class, 'lookup'])->name('verify.lookup');
    Route::post('/verify/{pass}/checkin', [PassVerificationController::class, 'checkIn'])->name('verify.checkin');
    Route::post('/logs/{log}/checkout', [PassVerificationController::class, 'checkOut'])->name('logs.checkout');

    // Walk-in Visitor Management
    Route::get('/walkin', [VisitorLogController::class, 'walkin'])->name('walkin');
    Route::post('/walkin', [VisitorLogController::class, 'storeWalkin'])->name('walkin.store');

    // Logs & Overstay Alerts
    Route::get('/logs', [VisitorLogController::class, 'logs'])->name('logs');
    Route::get('/overstay', [VisitorLogController::class, 'overstayAlerts'])->name('overstay');
});

<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\AmenityBooking;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmenityBookingController extends Controller
{
    /**
     * Display Amenity Catalog & Resident's Bookings
     */
    public function index(): View
    {
        $user = auth()->user();

        $amenities = Amenity::where('is_active', true)->get();

        $myBookings = AmenityBooking::with('amenity')
            ->where('resident_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('resident.amenities.index', compact('amenities', 'myBookings'));
    }

    /**
     * Book Amenity Slot with collision check
     */
    public function book(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'amenity_id' => ['required', 'exists:amenities,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:6'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $amenity = Amenity::findOrFail($validated['amenity_id']);

        $startTimeStr = $validated['start_time'].':00';
        $startCarbon = Carbon::createFromTimeString($startTimeStr);
        $endCarbon = (clone $startCarbon)->addHours($validated['duration_hours']);
        $endTimeStr = $endCarbon->format('H:i:s');

        // Check if within open hours
        if ($startTimeStr < $amenity->open_time || $endTimeStr > $amenity->close_time) {
            return back()->with('error', "Selected hours fall outside operational hours ({$amenity->open_time} to {$amenity->close_time}).");
        }

        // Check capacity
        if ($validated['guest_count'] > $amenity->capacity) {
            return back()->with('error', "Guest count exceeds maximum amenity capacity of {$amenity->capacity} persons.");
        }

        // Slot collision check
        $collision = AmenityBooking::where('amenity_id', $amenity->id)
            ->where('booking_date', $validated['booking_date'])
            ->where('status', 'confirmed')
            ->where(function ($query) use ($startTimeStr, $endTimeStr) {
                $query->whereBetween('start_time', [$startTimeStr, $endTimeStr])
                    ->orWhereBetween('end_time', [$startTimeStr, $endTimeStr])
                    ->orWhere(function ($q) use ($startTimeStr, $endTimeStr) {
                        $q->where('start_time', '<=', $startTimeStr)
                            ->where('end_time', '>=', $endTimeStr);
                    });
            })
            ->exists();

        if ($collision) {
            return back()->with('error', "The selected slot ({$startTimeStr} - {$endTimeStr}) on {$validated['booking_date']} is already reserved. Please pick another time slot.");
        }

        $totalFee = $amenity->fee_per_hour * $validated['duration_hours'];
        $bkgNumber = 'BKG-'.date('Ym').'-'.str_pad((string) (AmenityBooking::count() + 1), 3, '0', STR_PAD_LEFT);

        $booking = AmenityBooking::create([
            'booking_number' => $bkgNumber,
            'amenity_id' => $amenity->id,
            'resident_id' => $user->id,
            'flat_id' => $user->flat_id,
            'booking_date' => $validated['booking_date'],
            'start_time' => $startTimeStr,
            'end_time' => $endTimeStr,
            'guest_count' => $validated['guest_count'],
            'total_amount' => $totalFee,
            'status' => 'confirmed',
            'notes' => $validated['notes'],
        ]);

        AuditLog::log('book_amenity', 'amenities', $booking->id, "Reserved {$amenity->name} for {$validated['booking_date']} {$startTimeStr}-{$endTimeStr}");

        return back()->with('success', "Amenity reservation confirmed for {$amenity->name}! Booking Ref: {$bkgNumber}.");
    }

    /**
     * Cancel Amenity Booking
     */
    public function cancel(AmenityBooking $booking): RedirectResponse
    {
        $user = auth()->user();
        if ($booking->resident_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        AuditLog::log('cancel_amenity_booking', 'amenities', $booking->id, "Booking {$booking->booking_number} cancelled.");

        return back()->with('info', "Booking {$booking->booking_number} has been cancelled.");
    }
}

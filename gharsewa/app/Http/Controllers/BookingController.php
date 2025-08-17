<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with(['service', 'provider'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Service $service)
    {
        return view('bookings.create', compact('service'));
    }

    public function store(Request $request, Service $service)
    {
        $request->validate([
            'booking_date' => 'required|date|after:now',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check if service is available
        if (!$service->is_active) {
            return back()->with('error', 'This service is currently unavailable.');
        }

        // Check if provider is the same as customer
        if ($service->user_id === Auth::id()) {
            return back()->with('error', 'You cannot book your own service.');
        }

        DB::beginTransaction();
        try {
            $totalAmount = $service->price;
            $platformFee = $totalAmount * 0.10; // 10% platform fee
            $providerCommission = $totalAmount - $platformFee;

            $booking = Booking::create([
                'customer_id' => Auth::id(),
                'provider_id' => $service->user_id,
                'service_id' => $service->id,
                'booking_date' => $request->booking_date,
                'address' => $request->address,
                'notes' => $request->notes,
                'total_amount' => $totalAmount,
                'provider_commission' => $providerCommission,
                'platform_fee' => $platformFee,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            // Update service booking count
            $service->increment('total_bookings');

            DB::commit();

            return redirect()->route('bookings.show', $booking)
                ->with('success', 'Booking request sent successfully! Please wait for provider confirmation.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        $booking->load(['service', 'customer', 'provider', 'review']);

        return view('bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $this->authorize('updateStatus', $booking);

        $request->validate([
            'status' => 'required|in:confirmed,rejected,in_progress,completed,cancelled',
        ]);

        $booking->status = $request->status;
        
        if ($request->status === 'completed') {
            $booking->completed_at = now();
        }
        
        $booking->save();

        return back()->with('success', 'Booking status updated successfully.');
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('cancel', $booking);

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Booking cancelled successfully.');
    }

    public function providerBookings()
    {
        $bookings = Auth::user()->providedBookings()
            ->with(['service', 'customer'])
            ->latest()
            ->paginate(10);

        return view('bookings.provider', compact('bookings'));
    }
}

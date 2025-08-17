<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_providers' => User::providers()->count(),
            'total_customers' => User::customers()->count(),
            'total_services' => Service::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('platform_fee'),
            'monthly_revenue' => Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('platform_fee'),
        ];

        $recent_bookings = Booking::with(['service', 'customer', 'provider'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings'));
    }

    public function services()
    {
        $services = Service::with(['user', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.services', compact('services'));
    }

    public function bookings()
    {
        $bookings = Booking::with(['service', 'customer', 'provider'])
            ->latest()
            ->paginate(20);

        return view('admin.bookings', compact('bookings'));
    }

    public function users()
    {
        $users = User::latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function toggleUserStatus(User $user)
    {
        $user->is_verified = !$user->is_verified;
        $user->save();

        return back()->with('success', 'User status updated successfully.');
    }

    public function toggleServiceStatus(Service $service)
    {
        $service->is_active = !$service->is_active;
        $service->save();

        return back()->with('success', 'Service status updated successfully.');
    }
}

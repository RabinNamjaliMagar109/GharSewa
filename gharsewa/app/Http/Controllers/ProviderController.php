<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'provider']);
    }

    public function dashboard()
    {
        $stats = [
            'total_services' => Auth::user()->services()->count(),
            'active_services' => Auth::user()->services()->where('is_active', true)->count(),
            'total_bookings' => Auth::user()->providedBookings()->count(),
            'pending_bookings' => Auth::user()->providedBookings()->where('status', 'pending')->count(),
            'confirmed_bookings' => Auth::user()->providedBookings()->where('status', 'confirmed')->count(),
            'completed_bookings' => Auth::user()->providedBookings()->where('status', 'completed')->count(),
            'total_earnings' => Auth::user()->providedBookings()
                ->where('status', 'completed')
                ->where('payment_status', 'paid')
                ->sum('provider_commission'),
        ];

        $recent_bookings = Auth::user()->providedBookings()
            ->with(['service', 'customer'])
            ->latest()
            ->limit(5)
            ->get();

        return view('provider.dashboard', compact('stats', 'recent_bookings'));
    }

    public function services()
    {
        $services = Auth::user()->services()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('provider.services', compact('services'));
    }

    public function createService()
    {
        $categories = \App\Models\Category::active()->get();
        return view('provider.services.create', compact('categories'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'duration' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'availability' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $serviceData = $request->all();
        $serviceData['user_id'] = Auth::id();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $serviceData['image'] = $imagePath;
        }

        Service::create($serviceData);

        return redirect()->route('provider.services')
            ->with('success', 'Service created successfully.');
    }

    public function editService(Service $service)
    {
        $this->authorize('update', $service);
        
        $categories = \App\Models\Category::active()->get();
        return view('provider.services.edit', compact('service', 'categories'));
    }

    public function updateService(Request $request, Service $service)
    {
        $this->authorize('update', $service);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'duration' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'availability' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $serviceData = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $serviceData['image'] = $imagePath;
        }

        $service->update($serviceData);

        return redirect()->route('provider.services')
            ->with('success', 'Service updated successfully.');
    }

    public function destroyService(Service $service)
    {
        $this->authorize('delete', $service);
        
        $service->delete();
        
        return redirect()->route('provider.services')
            ->with('success', 'Service deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $popularServices = Service::with(['user', 'category'])
            ->active()
            ->orderBy('total_bookings', 'desc')
            ->limit(6)
            ->get();

        $categories = Category::active()
            ->orderBy('name')
            ->get();

        return view('home', compact('popularServices', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}

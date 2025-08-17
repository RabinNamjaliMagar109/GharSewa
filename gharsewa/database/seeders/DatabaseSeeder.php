<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@gharsewa.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_verified' => true,
            'phone' => '9800000000',
            'address' => 'Kathmandu, Nepal',
        ]);

        // Create sample providers
        $providers = [
            [
                'name' => 'Ram Kumar',
                'email' => 'ram@provider.com',
                'password' => Hash::make('password'),
                'role' => 'provider',
                'is_verified' => true,
                'phone' => '9800000001',
                'address' => 'Kathmandu, Nepal',
            ],
            [
                'name' => 'Sita Sharma',
                'email' => 'sita@provider.com',
                'password' => Hash::make('password'),
                'role' => 'provider',
                'is_verified' => true,
                'phone' => '9800000002',
                'address' => 'Pokhara, Nepal',
            ],
            [
                'name' => 'Hari Bahadur',
                'email' => 'hari@provider.com',
                'password' => Hash::make('password'),
                'role' => 'provider',
                'is_verified' => true,
                'phone' => '9800000003',
                'address' => 'Lalitpur, Nepal',
            ],
        ];

        foreach ($providers as $provider) {
            User::create($provider);
        }

        // Create sample customers
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@customer.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_verified' => true,
                'phone' => '9800000004',
                'address' => 'Kathmandu, Nepal',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@customer.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'is_verified' => true,
                'phone' => '9800000005',
                'address' => 'Bhaktapur, Nepal',
            ],
        ];

        foreach ($customers as $customer) {
            User::create($customer);
        }

        // Create sample categories
        $categories = [
            ['name' => 'Plumbing', 'slug' => 'plumbing', 'description' => 'Professional plumbing services', 'icon' => 'fas fa-faucet'],
            ['name' => 'Electrical', 'slug' => 'electrical', 'description' => 'Electrical installation and repair', 'icon' => 'fas fa-bolt'],
            ['name' => 'Cleaning', 'slug' => 'cleaning', 'description' => 'Home and office cleaning services', 'icon' => 'fas fa-broom'],
            ['name' => 'Painting', 'slug' => 'painting', 'description' => 'Interior and exterior painting', 'icon' => 'fas fa-paint-brush'],
            ['name' => 'Carpentry', 'slug' => 'carpentry', 'description' => 'Furniture and woodwork services', 'icon' => 'fas fa-hammer'],
            ['name' => 'HVAC', 'slug' => 'hvac', 'description' => 'Heating, ventilation, and air conditioning', 'icon' => 'fas fa-snowflake'],
            ['name' => 'Gardening', 'slug' => 'gardening', 'description' => 'Garden maintenance and landscaping', 'icon' => 'fas fa-seedling'],
            ['name' => 'Pest Control', 'slug' => 'pest-control', 'description' => 'Pest control and extermination', 'icon' => 'fas fa-bug'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample services
        $services = [
            [
                'user_id' => 2,
                'category_id' => 1,
                'title' => 'Complete Bathroom Plumbing',
                'description' => 'Professional bathroom plumbing services including installation, repair, and maintenance of all bathroom fixtures.',
                'price' => 2500,
                'duration' => '2-3 hours',
                'is_active' => true,
                'total_bookings' => 15,
            ],
            [
                'user_id' => 2,
                'category_id' => 2,
                'title' => 'Electrical Wiring & Installation',
                'description' => 'Complete electrical wiring services for new and existing buildings.',
                'price' => 3500,
                'duration' => '2-3 hours',
                'is_active' => true,
                'total_bookings' => 12,
            ],
            [
                'user_id' => 3,
                'category_id' => 3,
                'title' => 'Deep Home Cleaning',
                'description' => 'Comprehensive deep cleaning service for your entire home.',
                'price' => 2000,
                'duration' => '4-5 hours',
                'is_active' => true,
                'total_bookings' => 25,
            ],
            [
                'user_id' => 3,
                'category_id' => 4,
                'title' => 'Interior Wall Painting',
                'description' => 'Professional interior wall painting with high-quality paints.',
                'price' => 1500,
                'duration' => '1-2 days',
                'is_active' => true,
                'total_bookings' => 8,
            ],
            [
                'user_id' => 4,
                'category_id' => 5,
                'title' => 'Furniture Repair & Assembly',
                'description' => 'Expert furniture repair and assembly services.',
                'price' => 1800,
                'duration' => '2-3 hours',
                'is_active' => true,
                'total_bookings' => 10,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create sample bookings
        $bookings = [
            [
                'customer_id' => 5,
                'provider_id' => 2,
                'service_id' => 1,
                'booking_date' => now()->addDays(2),
                'booking_time' => '10:00',
                'address' => 'Kathmandu, Nepal',
                'status' => 'pending',
                'total_amount' => 2500,
                'notes' => 'Please bring necessary tools',
            ],
            [
                'customer_id' => 6,
                'provider_id' => 3,
                'service_id' => 3,
                'booking_date' => now()->addDays(1),
                'booking_time' => '14:00',
                'address' => 'Bhaktapur, Nepal',
                'status' => 'confirmed',
                'total_amount' => 2000,
                'notes' => 'Deep cleaning for 2BHK apartment',
            ],
            [
                'customer_id' => 5,
                'provider_id' => 4,
                'service_id' => 5,
                'booking_date' => now()->addDays(3),
                'booking_time' => '09:00',
                'address' => 'Kathmandu, Nepal',
                'status' => 'completed',
                'total_amount' => 1800,
                'notes' => 'Assemble new dining table',
            ],
        ];

        foreach ($bookings as $booking) {
            Booking::create($booking);
        }

        // Create sample reviews
        $reviews = [
            [
                'customer_id' => 5,
                'provider_id' => 2,
                'service_id' => 1,
                'booking_id' => 1,
                'rating' => 5,
                'comment' => 'Excellent service! Very professional and punctual.',
            ],
            [
                'customer_id' => 6,
                'provider_id' => 3,
                'service_id' => 3,
                'booking_id' => 2,
                'rating' => 4,
                'comment' => 'Good service, but took longer than expected.',
            ],
            [
                'customer_id' => 5,
                'provider_id' => 4,
                'service_id' => 5,
                'booking_id' => 3,
                'rating' => 5,
                'comment' => 'Perfect! Exactly what I needed.',
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }

        $this->command->info('Database seeded successfully!');
    }
}

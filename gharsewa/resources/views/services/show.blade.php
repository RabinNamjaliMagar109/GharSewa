@extends('layouts.app')

@section('title', $service->title . ' - GharSewa')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Service Image -->
            <div class="mb-4">
                <img src="{{ $service->image ? asset('storage/' . $service->image) : 'https://via.placeholder.com/800x500/007bff/ffffff?text=' . urlencode($service->title) }}" 
                     alt="{{ $service->title }}" 
                     class="img-fluid rounded shadow">
            </div>

            <!-- Service Details -->
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="card-title">{{ $service->title }}</h1>
                    <div class="mb-3">
                        <span class="badge bg-primary">{{ $service->category->name }}</span>
                        <span class="badge bg-success">{{ $service->rating }}/5 ({{ $service->total_reviews }} reviews)</span>
                    </div>
                    <p class="card-text">{{ $service->description }}</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Service Details</h5>
                            <ul class="list-unstyled">
                                <li><strong>Price:</strong> Rs. {{ number_format($service->price) }}</li>
                                <li><strong>Duration:</strong> {{ $service->duration ?? 'Not specified' }}</li>
                                <li><strong>Provider:</strong> {{ $service->user->name }}</li>
                                <li><strong>Total Bookings:</strong> {{ $service->total_bookings }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Availability</h5>
                            @if($service->availability)
                                <ul>
                                    @foreach($service->availability as $day => $times)
                                        <li><strong>{{ ucfirst($day) }}:</strong> {{ $times }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p>Contact provider for availability</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h3>Customer Reviews</h3>
                    @if($service->reviews->count() > 0)
                        @foreach($service->reviews as $review)
                            <div class="border-bottom mb-3 pb-3">
                                <div class="d-flex justify-content-between">
                                    <h6>{{ $review->customer->name }}</h6>
                                    <div>
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-1">{{ $review->comment }}</p>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    @else
                        <p>No reviews yet. Be the first to review this service!</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Booking Card -->
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="card-title">Book This Service</h4>
                    <h3 class="text-primary mb-3">Rs. {{ number_format($service->price) }}</h3>
                    
                    @auth
                        @if(Auth::id() !== $service->user_id)
                            <a href="{{ route('bookings.create', $service) }}" class="btn btn-primary btn-lg w-100 mb-3">
                                Book Now
                            </a>
                        @else
                            <div class="alert alert-info">
                                This is your own service
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-3">
                            Login to Book
                        </a>
                    @endauth

                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt"></i> Verified Provider
                        </small>
                    </div>
                </div>
            </div>

            <!-- Provider Info -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5>Service Provider</h5>
                    <div class="d-flex align-items-center">
                        <img src="{{ $service->user->avatar ? asset('storage/' . $service->user->avatar) : 'https://via.placeholder.com/50x50/6c757d/ffffff?text=' . substr($service->user->name, 0, 1) }}" 
                             alt="{{ $service->user->name }}" 
                             class="rounded-circle me-3" 
                             width="50" 
                             height="50">
                        <div>
                            <h6 class="mb-0">{{ $service->user->name }}</h6>
                            <small class="text-muted">{{ $service->user->email }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Services -->
            @if($relatedServices->count() > 0)
                <div class="card mt-4">
                    <div class="card-body">
                        <h5>Related Services</h5>
                        @foreach($relatedServices as $relatedService)
                            <div class="d-flex mb-3">
                                <img src="{{ $relatedService->image ? asset('storage/' . $relatedService->image) : 'https://via.placeholder.com/80x60/007bff/ffffff?text=' . substr($relatedService->title, 0, 1) }}" 
                                     alt="{{ $relatedService->title }}" 
                                     class="img-thumbnail me-3" 
                                     width="80" 
                                     height="60">
                                <div>
                                    <h6 class="mb-1">
                                        <a href="{{ route('services.show', $relatedService) }}" class="text-decoration-none">
                                            {{ Str::limit($relatedService->title, 30) }}
                                        </a>
                                    </h6>
                                    <small class="text-primary">Rs. {{ number_format($relatedService->price) }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

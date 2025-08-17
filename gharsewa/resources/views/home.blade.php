@extends('layouts.app')

@section('title', 'Home - GharSewa')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to GharSewa</h1>
                <p class="lead mb-4">Your trusted home service booking platform. Book reliable services from verified professionals in your area.</p>
                
                <!-- Search Bar -->
                <div class="search-bar position-relative">
                    <form action="{{ route('services.index') }}" method="GET" class="d-flex">
                        <input type="text" 
                               name="search" 
                               class="form-control form-control-lg me-2" 
                               placeholder="What service do you need?"
                               id="service-search">
                        <button type="submit" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <div id="search-suggestions" class="list-group position-absolute w-100" style="z-index: 1000; display: none;"></div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/600x400/6f42c1/ffffff?text=GharSewa+Services" 
                     alt="GharSewa Services" 
                     class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Popular Services -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Popular Services</h2>
        <div class="row">
            @foreach($popularServices as $service)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100 service-card">
                    <img src="{{ $service->image ? asset('storage/' . $service->image) : 'https://via.placeholder.com/300x200/007bff/ffffff?text=' . urlencode($service->category) }}" 
                         class="card-img-top" 
                         alt="{{ $service->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $service->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($service->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary">Rs. {{ number_format($service->price) }}</span>
                            <a href="{{ route('services.show', $service) }}" class="btn btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('services.index') }}" class="btn btn-outline-primary btn-lg">View All Services</a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Service Categories</h2>
        <div class="row">
            @foreach($categories as $category)
            <div class="col-md-3 col-6 mb-4">
                <a href="{{ route('services.index', ['category' => $category]) }}" class="text-decoration-none">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">{{ $category }}</h5>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose GharSewa?</h2>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                <h4>Verified Professionals</h4>
                <p class="text-muted">All service providers are verified and background checked</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                <h4>On-Time Service</h4>
                <p class="text-muted">Punctual service delivery with real-time tracking</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-money-bill-wave fa-3x text-primary mb-3"></i>
                <h4>Transparent Pricing</h4>
                <p class="text-muted">No hidden charges with upfront pricing</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.getElementById('service-search').addEventListener('input', function(e) {
    const query = e.target.value;
    const suggestions = document.getElementById('search-suggestions');
    
    if (query.length < 2) {
        suggestions.style.display = 'none';
        return;
    }
    
    fetch(`/services/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            suggestions.innerHTML = '';
            if (data.length > 0) {
                data.forEach(service => {
                    const item = document.createElement('a');
                    item.className = 'list-group-item list-group-item-action';
                    item.href = `/services/${service.id}`;
                    item.innerHTML = `${service.title} <span class="text-muted">- Rs. ${service.price}</span>`;
                    suggestions.appendChild(item);
                });
                suggestions.style.display = 'block';
            } else {
                suggestions.style.display = 'none';
            }
        });
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('.search-bar')) {
        document.getElementById('search-suggestions').style.display = 'none';
    }
});
</script>
@endpush

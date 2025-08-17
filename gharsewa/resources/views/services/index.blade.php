@extends('layouts.app')

@section('title', 'Services - GharSewa')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">All Services</h1>
            
            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('services.index') }}">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label>Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Min Price</label>
                                <input type="number" name="min_price" class="form-control" 
                                       value="{{ request('min_price') }}" placeholder="Min">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Max Price</label>
                                <input type="number" name="max_price" class="form-control" 
                                       value="{{ request('max_price') }}" placeholder="Max">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary form-control">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Services Grid -->
            <div class="row">
                @forelse($services as $service)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100 service-card">
                            <img src="{{ $service->image ? asset('storage/' . $service->image) : 'https://via.placeholder.com/300x200/007bff/ffffff?text=' . urlencode($service->category) }}" 
                                 class="card-img-top" 
                                 alt="{{ $service->title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $service->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($service->description, 100) }}</p>
                                <div class="mb-2">
                                    <span class="badge bg-secondary">{{ $service->category }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary">Rs. {{ number_format($service->price) }}</span>
                                    <a href="{{ route('services.show', $service) }}" class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <h4>No services found</h4>
                            <p>Try adjusting your search criteria or check back later for new services.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            new bootstrap.Alert(alert).close();
        });
    }, 5000);
});
</script>
@endpush

@extends('layouts.app')

@section('title', 'Book Service - ' . $service->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header">
                    <h4 class="mb-0">Book Service: {{ $service->title }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Service Details</h5>
                            <p><strong>Title:</strong> {{ $service->title }}</p>
                            <p><strong>Category:</strong> {{ $service->category->name }}</p>
                            <p><strong>Provider:</strong> {{ $service->user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Pricing</h5>
                            <p><strong>Service Price:</strong> Rs. {{ number_format($service->price) }}</p>
                            <p><strong>Platform Fee:</strong> Rs. {{ number_format($service->price * 0.10) }}</p>
                            <p class="h4 text-primary"><strong>Total:</strong> Rs. {{ number_format($service->price + ($service->price * 0.10)) }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('bookings.store', $service) }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="booking_date" class="form-label">Preferred Date & Time</label>
                            <input type="datetime-local" 
                                   class="form-control @error('booking_date') is-invalid @enderror" 
                                   id="booking_date" 
                                   name="booking_date" 
                                   value="{{ old('booking_date') }}" 
                                   min="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}" 
                                   required>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Service Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="Enter the complete address where service is required"
                                      required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Additional Notes (Optional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Any specific requirements or instructions">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Note:</strong> After booking, the provider will confirm your request. You'll receive a notification once confirmed.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar-check"></i> Confirm Booking
                            </button>
                            <a href="{{ route('services.show', $service) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Service
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

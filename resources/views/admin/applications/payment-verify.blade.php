{{-- resources/views/admin/applications/payment-verify.blade.php --}}
@extends('layouts.app')

@section('title', 'Verify Payment')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Verify Payment - {{ $application->application_reference }}</h5>
                </div>
                <div class="card-body">
                    <div class="application-info mb-4">
                        <h6>Application Information</h6>
                        <p><strong>Student:</strong> {{ $application->student->first_name }} {{ $application->student->last_name }}</p>
                        <p><strong>Email:</strong> {{ $application->student->user->email }}</p>
                        <p><strong>Phone:</strong> {{ $application->student->phone_number }}</p>
                        <p><strong>Amount:</strong> $50.00 USD (≈ 30,000 FCFA)</p>
                        <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $application->payment_method)) }}</p>
                        @if($application->mobile_number)
                            <p><strong>Mobile Number:</strong> {{ $application->mobile_number }}</p>
                        @endif
                        @if($application->transaction_reference)
                            <p><strong>Transaction Reference:</strong> {{ $application->transaction_reference }}</p>
                        @endif
                    </div>

                    <form action="{{ route('admin.applications.verify-payment', $application) }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="transaction_reference">Transaction Reference</label>
                            <input type="text" class="form-control" id="transaction_reference" 
                                   name="transaction_reference" value="{{ $application->transaction_reference }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="payment_status">Payment Status</label>
                            <select class="form-select" id="payment_status" name="payment_status" required>
                                <option value="verified">✅ Verified</option>
                                <option value="failed">❌ Failed</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Confirm Payment
                            </button>
                            <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
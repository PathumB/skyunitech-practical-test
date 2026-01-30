@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5 text-center">
                    <i class="bi bi-envelope-check-fill" style="font-size: 5rem; color: #667eea;"></i>
                    <h3 class="mt-4 fw-bold">Verify Your Email</h3>
                    <p class="text-muted mb-4">
                        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between gap-2">
                        <form method="POST" action="{{ route('verification.send') }}" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-arrow-clockwise me-2"></i>Resend Verification Email
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
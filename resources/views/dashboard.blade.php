@extends('layouts.app')

@section('content')
    <div class="dashboard-shell">
        <div class="dashboard-hero card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3">Corporate HR Dashboard</span>
                        <h1 class="fw-bold mb-2">Welcome back, {{ Auth::user()->name }}</h1>
                        <p class="text-secondary mb-0">Welcome to the Employee Management System. Manage departments and users efficiently from one place.</p>
                        <div class="mt-3 text-muted small fw-semibold">
                            {{ now()->format('l, F j, Y') }}
                        </div>
                    </div>
                    <div class="hero-chip rounded-4 px-4 py-3">
                        <div class="small text-uppercase text-muted">Today</div>
                        <div class="fw-bold fs-5 text-primary">{{ now()->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

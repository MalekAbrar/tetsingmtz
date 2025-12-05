@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4 fw-semibold text-dark">
        Welcome to <span class="text-primary">MTZInfotech</span> Admin Dashboard
    </h2>

    <div class="row g-4">
        <!-- Projects -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient bg-success text-white rounded-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fs-5">📁 Projects</span>
                        <i class="bi bi-folder2-open fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $projectCount }}</h3>
                    <small>Ongoing & Completed</small>
                </div>
            </div>
        </div>

        <!-- Services -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient bg-primary text-white rounded-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fs-5">🛠️ Services</span>
                        <i class="bi bi-gear fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $serviceCount }}</h3>
                    <small>Available Services</small>
                </div>
            </div>
        </div>

        <!-- Clients -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient bg-info text-white rounded-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fs-5">👤 Clients</span>
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $userCount }}</h3>
                    <small>Registered Clients</small>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-gradient bg-warning text-white rounded-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fs-5">✉️ Messages</span>
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $messageCount }}</h3>
                    <small>Contact Inquiries</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

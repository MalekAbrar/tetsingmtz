@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <h1 class="mb-4 fw-semibold text-dark">
            Welcome to <span class="text-primary">MTZInfotech</span> Admin Dashboard
        </h1>

        <div class="row g-4">
            <!-- Projects Card -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Projects</h5>
                        <h3 class="card-text fw-bold">{{ $projectCount }}</h3>
                        <small>Ongoing & Completed</small>
                    </div>
                </div>
            </div>

            <!-- Services Card -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Services</h5>
                        <h3 class="card-text fw-bold">{{ $serviceCount }}</h3>
                        <small>Available Services</small>
                    </div>
                </div>
            </div>

            <!-- Clients Card -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Clients</h5>
                        <h3 class="card-text fw-bold">{{ $userCount }}</h3>
                        <small>Registered Clients</small>
                    </div>
                </div>
            </div>

            <!-- Messages Card -->
            <div class="col-md-3">
                <div class="card shadow-sm border-0 bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Messages</h5>
                        <h3 class="card-text fw-bold">{{ $messageCount }}</h3>
                        <small>Contact Messages</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.layouts.app') {{-- Make sure this matches your layout --}}

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Services</h3>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Add New Service</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Icon</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Description (Hover)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td><i class="{{ $service->icon }}"></i> <small>{{ $service->icon }}</small></td>
                    <td>{{ $service->title }}</td>
                    <td>{{ $service->subtitle }}</td>
                    <td>{{ Str::limit($service->description, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline-block"
                              onsubmit="return confirm('Are you sure you want to delete this service?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No services found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

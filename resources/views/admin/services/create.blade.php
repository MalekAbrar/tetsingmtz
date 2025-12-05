@extends('admin.layouts.app') {{-- Make sure this matches your layout --}}

@section('content')
<div class="container py-4">
    <h3>Add New Service</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Icon (Bootstrap Icon Class)</label>
            <input type="text" name="icon" class="form-control" placeholder="e.g., bi bi-phone" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g., App Development" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" placeholder="e.g., iOS & Android" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description (Hover text)</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Add Services</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection



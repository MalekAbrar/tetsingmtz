@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Service</h2>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="icon" class="form-label">Bootstrap Icon Class</label>
            <input type="text" name="icon" class="form-control" value="{{ $service->icon }}" required>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Service Title</label>
            <input type="text" name="title" class="form-control" value="{{ $service->title }}" required>
        </div>

        <div class="mb-3">
            <label for="subtitle" class="form-label">Service Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ $service->subtitle }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Hover Description</label>
            <textarea name="description" class="form-control" rows="3" required>{{ $service->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

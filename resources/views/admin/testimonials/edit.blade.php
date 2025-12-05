@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Edit Testimonial</h2>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="position" class="form-label">Position:</label>
                <input type="text" name="position" value="{{ old('position', $testimonial->position) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="quote" class="form-label">Quote:</label>
                <textarea name="quote" class="form-control" rows="4" required>{{ old('quote', $testimonial->quote) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating (1-5):</label>
                <input type="number" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="form-control" min="1" max="5" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image:</label>
                <input type="file" name="image" class="form-control">
                @if($testimonial->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $testimonial->image) }}" alt="Current Image" width="100">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Update Testimonial</button>
        </form>
    </div>
@endsection

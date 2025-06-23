@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Add New Testimonial</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name">Client Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label for="position">Client Position</label>
            <input type="text" name="position" class="form-control" required value="{{ old('position') }}">
        </div>

        <div class="mb-3">
            <label for="quote">Client Quote</label>
            <textarea name="quote" class="form-control" rows="3" required>{{ old('quote') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="rating">Rating (1 to 5)</label>
            <input type="number" name="rating" class="form-control" min="1" max="5" required value="{{ old('rating', 5) }}">
        </div>

        <div class="mb-3">
            <label for="image">Client Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Testimonial</button>
    </form>
</div>
@endsection

@extends('admin.layouts.app')

@section('content')
<div class="container py-4">
    <h2>Add New Slider</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Subtitle</label>
            <input type="text" name="subtitle" class="form-control" required>
        </div>
        <button class="btn btn-success">Save</button>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

@extends('admin.layouts.app')
@section('content')
<h1>Add New Career</h1>
<form action="{{ route('admin.career.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
        <label>Image</label>
        <input name="image" type="file" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Last Updated (optional)</label>
        <input name="last_updated" class="form-control">
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection


@extends('admin.layouts.app')
  

 @section('content')

<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="4" required></textarea>
  </div>
  <div class="mb-3">
    <label>Image</label>
    <input type="file" name="image" class="form-control" required>
  </div>
  <button class="btn btn-primary">Save</button>
</form>

@endsection

@extends('admin.layouts.app')

@section('content')

<a href="{{ route('testimonials.create') }}" class="btn btn-success mb-3">Add Testimonial</a>

<table class="table">
  <thead>
    <tr>
      <th>Image</th>
      <th>Name</th>
      <th>Position</th>
      <th>Rating</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($testimonials as $t)
      <tr>
        <td><img src="{{ asset('storage/' . $t->image) }}" width="60"></td>
        <td>{{ $t->name }}</td>
        <td>{{ $t->position }}</td>
        <td>{{ $t->rating }} ★</td>
        <td>
          <a href="{{ route('testimonials.edit', $t->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('testimonials.destroy', $t->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
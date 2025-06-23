@extends('admin.layouts.app')

@section('content')
<a href="{{ route('admin.projects.create') }}" class="btn btn-success mb-3">Add New Project</a>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Image</th>
      <th>Title</th>
      <th>Description</th>
      <th width="180">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($projects as $project)
      <tr>
        <td><img src="{{ asset('storage/' . $project->image) }}" width="100"></td>
        <td>{{ $project->title }}</td>
        <td>{{ \Str::limit($project->description, 50) }}</td>
        <td>
          <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-primary">Edit</a>

          <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this project?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection

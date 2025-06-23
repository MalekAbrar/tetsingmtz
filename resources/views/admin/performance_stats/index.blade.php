@extends('admin.layouts.app')

@section('content')
<a href="{{ route('admin.performance-stats.create') }}" class="btn btn-primary">Add Stat</a>
<table class="table">
  <thead>
    <tr>
      <th>Title</th>
      <th>Value</th>
      <th>Color</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($stats as $stat)
    <tr>
      <td>{{ $stat->title }}</td>
      <td>{{ $stat->value }}</td>
      <td><span class="{{ $stat->color }}">{{ $stat->color }}</span></td>
      <td>
        <a href="{{ route('admin.performance-stats.edit', $stat->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('admin.performance-stats.destroy', $stat->id) }}" method="POST" style="display:inline;">
          @csrf @method('DELETE')
          <button class="btn btn-danger">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection

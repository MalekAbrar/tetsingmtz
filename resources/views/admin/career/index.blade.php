@extends('admin.layouts.app')
@section('content')
<h1>Careers</h1>
<a href="{{ route('admin.career.create') }}" class="btn btn-primary mb-3">Add Job</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Description</th>
            <th>Last Updated</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($careers as $job)
        <tr>
            <td><img src="{{ asset('storage/' . $job->image) }}" width="80"></td>
            <td>{{ $job->title }}</td>
            <td>{{ Str::limit($job->description, 50) }}</td>
            <td>{{ $job->last_updated }}</td>
            <td>
                <form action="{{ route('admin.career.destroy', $job->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

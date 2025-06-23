@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Performance Stat</h2>

    <form action="{{ route('admin.performance-stats.update', $stat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ $stat->title }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Value</label>
            <input type="text" name="value" value="{{ $stat->value }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection

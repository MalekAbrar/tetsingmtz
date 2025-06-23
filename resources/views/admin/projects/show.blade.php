@extends('admin.layouts.app')

@section('title', 'Project Details')

@section('content')
<div class="container mt-4">
    <h2>{{ $project->title }}</h2>
    <p>{{ $project->description }}</p>

    @if ($project->image)
        <img src="{{ asset('storage/' . $project->image) }}" width="300">
    @endif

    <br><br>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection

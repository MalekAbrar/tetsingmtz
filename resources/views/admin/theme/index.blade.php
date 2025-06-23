@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Theme Settings</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.theme.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="mode" class="form-label">Select Theme Mode</label>
            <select name="mode" id="mode" class="form-select">
                <option value="light" {{ $themeSetting->mode == 'light' ? 'selected' : '' }}>Light</option>
                <option value="dark" {{ $themeSetting->mode == 'dark' ? 'selected' : '' }}>Dark</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save Theme</button>
    </form>
</div>
@endsection

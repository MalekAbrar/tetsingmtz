@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Theme Settings</h4>
    <form method="POST" action="{{ route('admin.theme.update') }}">
        @csrf
        @method('PUT')
        <select name="mode" class="form-select w-25">
            <option value="light" {{ $theme == 'light' ? 'selected' : '' }}>Light</option>
            <option value="dark" {{ $theme == 'dark' ? 'selected' : '' }}>Dark</option>
        </select>
        <button type="submit" class="btn btn-primary mt-2">Save</button>
    </form>
</div>
@endsection 

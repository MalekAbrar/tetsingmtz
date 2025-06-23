@extends('admin.layouts.app') {{-- Make sure this path is correct --}}

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Add Performance Stat</h1>

    <form action="{{ route('admin.performance-stats.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Title</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Value</label>
            <input type="text" name="value" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Color Class (e.g. text-blue-600)</label>
            <input type="text" name="color" class="w-full border px-3 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
    </form>
</div>
@endsection

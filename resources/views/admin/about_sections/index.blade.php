@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">About Section List</h2>

    <table class="w-full border">
        <thead>
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Title</th>
                <th class="border p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $section)
            <tr>
                <td class="border p-2">{{ $section->id }}</td>
                <td class="border p-2">{{ $section->main_title }}</td>
                <td class="border p-2">
                    <a href="{{ route('about-sections.edit', $section->id) }}" class="text-blue-600 underline">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

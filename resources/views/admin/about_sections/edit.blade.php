@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Edit About Section</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('about-sections.update', $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block font-semibold">Main Title</label>
        <input type="text" name="main_title" class="w-full border p-2 mb-4" value="{{ $section->main_title }}">

        <label class="block font-semibold">Description</label>
        <textarea name="description" class="w-full border p-2 mb-4">{{ $section->description }}</textarea>

        <h3 class="text-lg font-semibold mt-6">Performance Cards</h3>

        @foreach($section->cards as $card)
            <div class="border p-4 my-4 rounded-lg">
                <label>Number</label>
                <input type="text" name="cards[{{ $card->id }}][number]" value="{{ $card->number }}" class="w-full border p-2 mb-2">

                <label>Title</label>
                <input type="text" name="cards[{{ $card->id }}][title]" value="{{ $card->title }}" class="w-full border p-2 mb-2">

                <label>Description</label>
                <input type="text" name="cards[{{ $card->id }}][description]" value="{{ $card->description }}" class="w-full border p-2 mb-2">

                <label>Color</label>
                <input type="text" name="cards[{{ $card->id }}][color]" value="{{ $card->color }}" class="w-full border p-2">
            </div>
        @endforeach

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
    </form>
</div>
@endsection

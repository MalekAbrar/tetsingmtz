@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4 fw-semibold text-dark">Create About Section</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('about-sections.store') }}" method="POST">
        @csrf

        <!-- Main Title -->
        <div class="mb-3">
            <label for="main_title" class="form-label">Main Title</label>
            <input type="text" name="main_title" id="main_title" class="form-control" value="{{ old('main_title') }}" required>
            @error('main_title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <!-- Cards -->
        <h5 class="mb-3">Cards</h5>
        <div id="card-container">
            <div class="card-item border p-3 mb-3">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="cards[0][number]" class="form-control" placeholder="Number" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="cards[0][title]" class="form-control" placeholder="Title" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="cards[0][description]" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="cards[0][color]" class="form-control" placeholder="Color (e.g., #ff0000)">
                    </div>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-card">+ Add Card</button>

        <!-- Submit -->
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Create Section</button>
            <a href="{{ route('about-sections.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    let cardIndex = 1;

    document.getElementById('add-card').addEventListener('click', function () {
        const container = document.getElementById('card-container');

        const newCard = `
        <div class="card-item border p-3 mb-3">
            <div class="row g-2">
                <div class="col-md-2">
                    <input type="text" name="cards[${cardIndex}][number]" class="form-control" placeholder="Number" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="cards[${cardIndex}][title]" class="form-control" placeholder="Title" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="cards[${cardIndex}][description]" class="form-control" placeholder="Description">
                </div>
                <div class="col-md-2">
                    <input type="text" name="cards[${cardIndex}][color]" class="form-control" placeholder="Color">
                </div>
            </div>
        </div>`;
        
        container.insertAdjacentHTML('beforeend', newCard);
        cardIndex++;
    });
</script>
@endsection

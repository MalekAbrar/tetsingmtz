@extends('admin.layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-semibold text-dark mb-0">Manage Navigation Links</h4>
    </div>

    <!-- Add New Navigation Link Form -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Add New Navigation Link</strong>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.nav.store') }}">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Label</label>
                        <input name="label" class="form-control" placeholder="e.g. About" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">URL</label>
                        <input name="url" class="form-control" placeholder="e.g. /about or #about">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Parent Menu</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- No Parent (Main Menu) --</option>
                            @foreach($navLinks as $link)
                                <option value="{{ $link->id }}">{{ $link->label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <input name="order" type="number" class="form-control" value="0">
                    </div>

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Current Navigation Menu Display -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-secondary text-white">
            <strong>Current Navigation Structure</strong>
        </div>
        <div class="card-body">
            @forelse($navLinks as $link)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="text-dark">{{ $link->label }}</strong>
                            <small class="text-muted">({{ $link->url ?? 'No URL' }})</small>
                        </div>
                        <form action="{{ route('admin.nav.destroy', $link->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>

                    @if($link->children->count())
                        <ul class="list-unstyled mt-2 ms-3">
                            @foreach($link->children as $child)
                                <li class="d-flex justify-content-between align-items-center border-bottom py-1">
                                    <span>└ <strong>{{ $child->label }}</strong> <small class="text-muted">({{ $child->url ?? 'No URL' }})</small></span>
                                    <form action="{{ route('admin.nav.destroy', $child->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @empty
                <div class="text-muted">No navigation links found.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

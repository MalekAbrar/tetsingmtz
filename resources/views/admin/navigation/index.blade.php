@extends('admin.layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-3">Add Navigation Link</h4>

    <form method="POST" action="{{ route('admin.nav.store') }}" class="mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <input name="label" class="form-control" placeholder="Label" required>
            </div>
            <div class="col-md-3">
                <input name="url" class="form-control" placeholder="URL (e.g. /about or #about)">
            </div>
            <div class="col-md-3">
                <select name="parent_id" class="form-select">
                    <option value="">-- No Parent (Main Menu) --</option>
                    @foreach($navLinks as $link)
                        <option value="{{ $link->id }}">{{ $link->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input name="order" type="number" class="form-control" placeholder="Order" value="0">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </div>
    </form>

    <hr>

    <h4>Current Navigation Menu</h4>
    <ul>
        @foreach($navLinks as $link)
            <li>
                <strong>{{ $link->label }}</strong> ({{ $link->url ?? 'no URL' }})
                <form action="{{ route('admin.nav.destroy', $link->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger ms-2">Delete</button>
                </form>

                @if($link->children->count())
                    <ul>
                        @foreach($link->children as $child)
                            <li>
                                └ {{ $child->label }} ({{ $child->url ?? 'no URL' }})
                                <form action="{{ route('admin.nav.destroy', $child->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger ms-2">Delete</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection

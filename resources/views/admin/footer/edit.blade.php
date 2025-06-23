@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Manage Footer Content</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<form action="{{ route('admin.footer.update') }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('POST')
        <!-- Company Logo -->
<div class="mb-3">
    <label class="form-label">Company Logo</label><br>
    @if($footer?->company_logo)
        <img src="{{ asset('storage/' . $footer->company_logo) }}" alt="Current Logo" height="50">
    @endif
    <input type="file" name="company_logo" class="form-control mt-2">
</div>


        <!-- Company Info -->
        <div class="mb-3">
            <label class="form-label">Company Info</label>
            <textarea name="company_info" class="form-control" rows="3">{{ old('company_info', $footer->company_info ?? '') }}</textarea>
        </div>

        <!-- Social Links -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Facebook Link</label>
                <input type="url" name="facebook_link" class="form-control" value="{{ old('facebook_link', $footer->facebook_link ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Twitter Link</label>
                <input type="url" name="twitter_link" class="form-control" value="{{ old('twitter_link', $footer->twitter_link ?? '') }}">
            </div>
            <div class="col-md-6 mt-2">
                <label class="form-label">Instagram Link</label>
                <input type="url" name="instagram_link" class="form-control" value="{{ old('instagram_link', $footer->instagram_link ?? '') }}">
            </div>
            <div class="col-md-6 mt-2">
                <label class="form-label">LinkedIn Link</label>
                <input type="url" name="linkedin_link" class="form-control" value="{{ old('linkedin_link', $footer->linkedin_link ?? '') }}">
            </div>
        </div>

        <!-- Quick Links -->
     <div class="mb-3">
    <label class="form-label">Quick Links (Label => URL)</label>
    <div id="quick-links-group">
        @if(!empty($footer->quick_links))
            @foreach($footer->quick_links as $label => $url)
                <div class="d-flex mb-2 quick-link-item">
                    <input type="text" name="quick_links_labels[]" value="{{ $label }}" class="form-control me-2" placeholder="Label">
                    <input type="url" name="quick_links_urls[]" value="{{ $url }}" class="form-control me-2" placeholder="URL">
                    <button type="button" class="btn btn-danger btn-sm remove-link">×</button>
                </div>
            @endforeach
        @endif

        <!-- Default empty input row -->
        <div class="d-flex mb-2 quick-link-item">
            <input type="text" name="quick_links_labels[]" class="form-control me-2" placeholder="Label">
            <input type="url" name="quick_links_urls[]" class="form-control me-2" placeholder="URL">
            <button type="button" class="btn btn-danger btn-sm remove-link">×</button>
        </div>
    </div>

    <button type="button" id="add-link" class="btn btn-sm btn-secondary mt-2">+ Add Link</button>
</div>
<script>
    document.getElementById('add-link').addEventListener('click', function () {
        const container = document.getElementById('quick-links-group');
        const html = `
            <div class="d-flex mb-2 quick-link-item">
                <input type="text" name="quick_links_labels[]" class="form-control me-2" placeholder="Label">
                <input type="url" name="quick_links_urls[]" class="form-control me-2" placeholder="URL">
                <button type="button" class="btn btn-danger btn-sm remove-link">×</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-link')) {
            e.target.closest('.quick-link-item').remove();
        }
    });
</script>


        <!-- Map Embed -->
        <div class="mb-3">
            <label class="form-label">Google Map Embed Code</label>
            <textarea name="map_embed" class="form-control" rows="3">{{ old('map_embed', $footer->map_embed ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Footer</button>
    </form>
</div>

@endsection

@section('scripts')
<script>
    // Optional JS to dynamically add/remove quick link fields
    document.querySelectorAll('.remove-link').forEach(btn => {
        btn.onclick = function () {
            this.closest('.quick-link-item').remove();
        };
    });
</script>
@endsection

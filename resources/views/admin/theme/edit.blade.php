<form action="{{ route('admin.theme.update') }}" method="POST">
  @csrf
  <select name="mode" class="form-control">
    <option value="light" {{ $themeSetting->mode == 'light' ? 'selected' : '' }}>Light</option>
    <option value="dark" {{ $themeSetting->mode == 'dark' ? 'selected' : '' }}>Dark</option>
  </select>
  <button type="submit" class="btn btn-primary mt-2">Update Theme</button>
</form>

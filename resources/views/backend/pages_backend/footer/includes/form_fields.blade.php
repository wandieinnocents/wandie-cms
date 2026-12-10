<div class="form-group mb-3">
    <label for="about_text" class="form-label">About Text</label>
    <textarea id="about_text" name="about_text" rows="4" class="form-control">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea>
    @error('about_text')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="copyright_text" class="form-label">Copyright Text</label>
    <input type="text" id="copyright_text" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}" class="form-control">
    @error('copyright_text')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="designer_text" class="form-label">Designers Text</label>
    <input type="text" id="designer_text" name="designer_text" value="{{ old('designer_text', $settings['designer_text'] ?? '') }}" class="form-control" placeholder="e.g. Designed by ...">
    @error('designer_text')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

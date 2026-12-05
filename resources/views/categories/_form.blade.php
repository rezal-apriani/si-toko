<div class="mb-3">
    <label for="name" class="form-label">
        Nama Kategori <span class="text-danger">*</span>
    </label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name) }}"
        @class([
            'form-control',
            'is-invalid' => $errors->has('name'),
        ])
        maxlength="100"
        required
    >

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">
        Deskripsi
    </label>

    <textarea
        id="description"
        name="description"
        rows="3"
        @class([
            'form-control',
            'is-invalid' => $errors->has('description'),
        ])
    >{{ old('description', $category->description) }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan
    </button>

    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
        Batal
    </a>
</div>
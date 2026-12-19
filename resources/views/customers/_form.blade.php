<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Kode Pelanggan</label>
        <input
            type="text"
            value="{{ $customer->code }}"
            class="form-control"
            disabled
        >
        <div class="form-text">Dibuat otomatis oleh sistem.</div>
    </div>

    <div class="col-md-8">
        <label for="name" class="form-label">
            Nama <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $customer->name) }}"
            @class(['form-control', 'is-invalid' => $errors->has('name')])
            maxlength="150"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Nomor HP</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $customer->phone) }}"
            @class(['form-control', 'is-invalid' => $errors->has('phone')])
            maxlength="20"
        >
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $customer->email) }}"
            @class(['form-control', 'is-invalid' => $errors->has('email')])
            maxlength="150"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Alamat</label>
        <textarea
            id="address"
            name="address"
            rows="3"
            @class(['form-control', 'is-invalid' => $errors->has('address')])
        >{{ old('address', $customer->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan
    </button>

    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
        Batal
    </a>
</div>
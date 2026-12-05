
<div class="row g-3">

    {{-- Nama Lengkap --}}
    <div class="col-md-6">
        <label for="name" class="form-label">
            Nama Lengkap <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            @class(['form-control', 'is-invalid' => $errors->has('name')])
            required
        >

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <label for="email" class="form-label">
            Email <span class="text-danger">*</span>
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            @class(['form-control', 'is-invalid' => $errors->has('email')])
            required
        >

        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nomor HP --}}
    <div class="col-md-6">
        <label for="phone" class="form-label">Nomor HP</label>

        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $user->phone) }}"
            @class(['form-control', 'is-invalid' => $errors->has('phone')])
        >

        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Role --}}
    <div class="col-md-6">
        <label for="role" class="form-label">
            Role <span class="text-danger">*</span>
        </label>

        <select
            id="role"
            name="role"
            @class(['form-select', 'is-invalid' => $errors->has('role')])
            required
        >
            @foreach ($roles as $role)
                <option
                    value="{{ $role->value }}"
                    @selected(old('role', $user->role?->value ?? 'petugas') === $role->value)
                >
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>

        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <label for="password" class="form-label">
            Password

            @if (! $user->exists)
                <span class="text-danger">*</span>
            @endif
        </label>

        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            @class(['form-control', 'is-invalid' => $errors->has('password')])
        >

        @if ($user->exists)
            <div class="form-text">
                Kosongkan bila tidak ingin mengganti password.
            </div>
        @endif

        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">
            Konfirmasi Password
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
            class="form-control"
        >
    </div>

    {{-- Status Akun --}}
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">

        <div class="form-check form-switch">
            <input
                type="checkbox"
                class="form-check-input"
                id="is_active"
                name="is_active"
                value="1"
                @checked(old('is_active', $user->is_active))
            >

            <label class="form-check-label" for="is_active">
                Akun aktif (dapat login)
            </label>
        </div>
    </div>

</div>

{{-- Tombol Aksi --}}
<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan
    </button>

    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
        Batal
    </a>
</div>

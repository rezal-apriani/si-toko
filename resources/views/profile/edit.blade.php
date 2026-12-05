
<x-layouts.app title="Profil Saya">
    <div class="row g-4">

        {{-- Data Profil --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    Data Profil
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Nama Lengkap --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                @class(['form-control', 'is-invalid' => $errors->has('name')])
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                @class(['form-control', 'is-invalid' => $errors->has('email')])
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Nomor HP --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor HP</label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                @class(['form-control', 'is-invalid' => $errors->has('phone')])
                            >

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Role --}}
                        <p class="small text-body-secondary">
                            Role:
                            <strong>{{ $user->role->label() }}</strong>
                            (hanya dapat diubah oleh admin)
                        </p>

                        {{-- Submit --}}
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Profil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ganti Password --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    Ganti Password
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Password Saat Ini --}}
                        <div class="mb-3">
                            <label for="current_password" class="form-label">
                                Password Saat Ini
                            </label>

                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                autocomplete="current-password"
                                @class([
                                    'form-control',
                                    'is-invalid' => $errors->updatePassword->has('current_password')
                                ])
                            >

                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-3">
                            <label for="new_password" class="form-label">
                                Password Baru (minimal 8 karakter)
                            </label>

                            <input
                                type="password"
                                id="new_password"
                                name="password"
                                autocomplete="new-password"
                                @class([
                                    'form-control',
                                    'is-invalid' => $errors->updatePassword->has('password')
                                ])
                            >

                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                id="new_password_confirmation"
                                name="password_confirmation"
                                autocomplete="new-password"
                                class="form-control"
                            >
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key me-1"></i>
                            Ganti Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>

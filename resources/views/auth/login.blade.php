
<x-layouts.guest title="Masuk">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Masuk ke Aplikasi</h2>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        @class(['form-control', 'is-invalid' => $errors->has('email')])
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        @class(['form-control', 'is-invalid' => $errors->has('password')])
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        class="form-check-input"
                        id="remember"
                        name="remember"
                        value="1"
                    >

                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Masuk
                </button>
            </form>
        </div>
    </div>

    {{-- Test Accounts --}}
    <p class="text-center text-body-secondary small mt-3">
        Akun uji: admin@sitoko.test, petugas@sitoko.test,
        pimpinan@sitoko.test (password: <code>password</code>)
    </p>
</x-layouts.guest>

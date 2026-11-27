<x-guest-layout>
    <div class="login-container">

        <!-- HEADER -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Welcome Back</h2>
            <p class="text-secondary mb-0">
                Masuk ke akun MitsuyaKeyspeed Anda.
            </p>
        </div>

        <!-- SESSION STATUS -->
        <x-auth-session-status
            class="mb-3"
            :status="session('status')"
        />

        <!-- ERROR VALIDATION -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Login gagal!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- USERNAME -->
            <div class="mb-3">
                <label for="username" class="form-label">
                    Username
                </label>

                <input
                    id="username"
                    type="text"
                    name="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <!-- REMEMBER ME -->
            <div class="mb-4">
                <div class="form-check">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="form-check-input"
                        value="1"
                    >

                    <label
                        for="remember_me"
                        class="form-check-label"
                    >
                        Remember me
                    </label>
                </div>
            </div>

            <!-- LOGIN BUTTON -->
            <div class="d-grid">
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    LOG IN
                </button>
            </div>

        </form>

        <!-- REGISTER LINK -->
        <div class="text-center mt-4">
            <span class="text-secondary">
                Belum memiliki akun?
            </span>

            <a
                href="{{ route('register') }}"
                class="auth-link"
            >
                Daftar sekarang
            </a>
        </div>

    </div>
</x-guest-layout>

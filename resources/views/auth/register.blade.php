<x-guest-layout>
    <div class="register-container">

        <!-- HEADER -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Create Account</h2>
            <p class="text-secondary mb-0">
                Daftarkan akun MitsuyaKeyspeed Anda.
            </p>
        </div>

        <form method="POST"
            action="{{ route('register') }}"
            enctype="multipart/form-data">

            @csrf

            @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Registrasi gagal!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- IDENTITAS MAHASISWA -->
            <div class="mb-4">
                <h5 class="fw-semibold mb-3">
                    Identitas Mahasiswa
                </h5>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nim"
                        name="nim"
                        value="{{ old('nim') }}"
                        placeholder="Masukkan NIM"
                        maxlength="30"
                        required
                        autofocus>
                    @error('nim')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap"
                        required>
                    @error('nama_lengkap')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input
                        type="text"
                        class="form-control"
                        id="tempat_lahir"
                        name="tempat_lahir"
                        value="{{ old('tempat_lahir') }}"
                        placeholder="Masukkan tempat lahir"
                        required>
                    @error('tempat_lahir')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir') }}"
                        max="{{ date('Y-m-d') }}"
                        required>
                    @error('tanggal_lahir')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <!-- INFORMASI AKUN -->
            <div class="mb-4">
                <h5 class="fw-semibold mb-3">
                    Informasi Akun
                </h5>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Buat username"
                        maxlength="50"
                        required
                        autocomplete="username">
                    @error('username')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email <span class="text-secondary fw-normal">(Opsional)</span>
                    </label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        autocomplete="email">
                    @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Buat password"
                        required
                        autocomplete="new-password">
                    @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                        autocomplete="new-password">
                    @error('password')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <!-- FOTO PROFIL -->
            <div class="mb-4">
                <h5 class="fw-semibold mb-3">Foto Profil</h5>

                <label for="foto" class="form-label">
                    Unggah Foto
                </label>

                <input
                    type="file"
                    class="form-control"
                    id="foto"
                    name="foto"
                    accept=".jpg,.jpeg,.png,.webp">

                <div class="form-text mt-2">
                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal ukuran 2 MB.
                </div>

                @error('foto')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- TOMBOL REGISTER -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    Daftar Sekarang
                </button>
            </div>

            <!-- LINK LOGIN -->
            <div class="text-center mt-4">
                <span class="text-secondary">
                    Sudah memiliki akun?
                </span>

                <a href="{{ route('login') }}" class="auth-link">
                    Masuk di sini
                </a>
            </div>

        </form>
    </div>
</x-guest-layout>

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                Dashboard MitsuyaKeyspeed
            </h2>
            <p class="text-secondary mb-0">
                Selamat datang di halaman informasi akun Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-5 bg-light min-vh-100">
        <div class="container">

            <!-- WELCOME CARD -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-2">
                        Halo, {{ Auth::user()->nama_lengkap }}!
                    </h4>
                    <p class="text-secondary mb-0">
                        Selamat datang kembali di MitsuyaKeyspeed.
                        Anda berhasil masuk ke sistem.
                    </p>
                </div>
            </div>

            <!-- PROFILE CARD -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        Informasi Profil Pengguna
                    </h5>

                    <div class="row align-items-center">

                        <!-- FOTO PROFIL -->
                        <div class="col-md-3 text-center mb-4 mb-md-0">

                            @if (Auth::user()->foto)
                                <img
                                    src="{{ asset('storage/' . Auth::user()->foto) }}"
                                    alt="Foto Profil"
                                    class="rounded-circle img-thumbnail"
                                    style="width: 160px; height: 160px; object-fit: cover;"
                                >
                            @else
                                <div
                                    class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                                    style="width: 160px; height: 160px; font-size: 48px;"
                                >
                                    {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}
                                </div>
                            @endif

                            <p class="fw-semibold mt-3 mb-0">
                                {{ Auth::user()->nama_lengkap }}
                            </p>

                            <small class="text-secondary">
                                {{ '@' . Auth::user()->username }}
                            </small>

                        </div>

                        <!-- DATA PENGGUNA -->
                        <div class="col-md-9">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            NIM
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->nim }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            Nama Lengkap
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->nama_lengkap }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            Username
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->username }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            Email
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            Tempat Lahir
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->tempat_lahir }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <small class="text-secondary">
                                            Tanggal Lahir
                                        </small>
                                        <div class="fw-semibold">
                                            {{ Auth::user()->tanggal_lahir->format('d F Y') }}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ACCOUNT STATUS -->
            <div class="mt-4 text-secondary small">
                <i class="bi bi-shield-check"></i>
                Akun Anda telah berhasil terautentikasi.
            </div>

        </div>
    </div>
</x-app-layout>

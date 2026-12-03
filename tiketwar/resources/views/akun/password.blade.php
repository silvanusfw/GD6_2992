@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card">
                <div class="card-header">
                    Ganti Kata Sandi
                </div>

                <div class="card-body">

                    <form action="{{ route('akun.password.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Kata sandi saat ini --}}
                        <div class="mb-3">
                            <label for="current_password"
                                   class="form-label">
                                Kata Sandi Saat Ini
                            </label>

                            <input type="password"
                                   name="current_password"
                                   id="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   autocomplete="current-password"
                                   required>

                            @error('current_password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Kata sandi baru --}}
                        <div class="mb-3">
                            <label for="password"
                                   class="form-label">
                                Kata Sandi Baru
                            </label>

                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password"
                                   required>

                            <small class="text-muted">
                                Minimal 8 karakter.
                            </small>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Konfirmasi kata sandi baru --}}
                        <div class="mb-3">
                            <label for="password_confirmation"
                                   class="form-label">
                                Konfirmasi Kata Sandi Baru
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password"
                                   required>
                        </div>

                        <a href="{{ url('/pesanan') }}"
                           class="btn btn-secondary">
                            Batal
                        </a>

                        <button type="submit"
                                class="btn btn-primary">
                            Simpan Kata Sandi
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
@extends('layouts.app')

@section('title', 'Sign Up')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h3 class="text-center mb-4">Sign Up</h3>

                {{-- Tampilkan error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

               <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control"
                            placeholder="Nama lengkap"
                            required
                        >
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control"
                            placeholder="example@gmail.com"
                            required
                        >
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Password"
                            required
                        >
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Masukkan ulang password"
                            required
                        >
                    </div>

                    {{-- Role (Admin / Staff / User) --}}
                    <div class="mb-3">
                        <label class="form-label">Daftar Sebagai</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <button type="submit" class="btn btn-primary w-100 py-2 mt-2">
                        SIGN UP
                    </button>
                </form>

                <p class="text-center mt-3">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login di sini</a>
                </p>

            </div>
        </div>

    </div>
</div>
@endsection

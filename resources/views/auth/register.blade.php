@extends('layouts.auth')

@section('title', 'Register - Siandalan Dishub Sulteng')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h1><i class="bi bi-person-plus" style="color: var(--primary); margin-right: 6px;"></i> Buat Akun</h1>
        <p>Daftar untuk menggunakan Siandalan</p>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        <div class="form-group">
            <label for="name"><i class="bi bi-person me-1"></i> Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                required
                autofocus
            >
            @error('name')
                <div class="error-message"><i class="bi bi-x-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email"><i class="bi bi-envelope me-1"></i> Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email Anda"
                class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                required
            >
            @error('email')
                <div class="error-message"><i class="bi bi-x-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password"><i class="bi bi-lock me-1"></i> Kata Sandi</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                    <i class="bi bi-eye" id="eyeIcon_password"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message"><i class="bi bi-x-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i> Konfirmasi Kata Sandi</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                >
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                    <i class="bi bi-eye" id="eyeIcon_password_confirmation"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-auth" id="btnRegister" style="margin-top: 8px;">
            <i class="bi bi-person-plus"></i>
            DAFTAR
        </button>
    </form>

    <div class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById('eyeIcon_' + inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
            btn.style.color = 'var(--primary)';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
            btn.style.color = '#94a3b8';
        }
    }
</script>
@endsection

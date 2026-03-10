@extends('layouts.auth')

@section('title', 'Login - Siandalan Dishub Sulteng')

@section('content')
<div class="auth-card">
    <div class="auth-header">
        <h1><i class="bi bi-box-arrow-in-right" style="color: var(--primary); margin-right: 6px;"></i> Masuk</h1>
        <p>Masuk ke akun Siandalan Anda</p>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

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
                autofocus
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
                    placeholder="Masukkan kata sandi"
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

        <div class="form-options">
            <label class="remember-me">
                <input type="checkbox" name="remember" id="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-auth" id="btnLogin">
            <i class="bi bi-box-arrow-in-right"></i>
            MASUK
        </button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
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

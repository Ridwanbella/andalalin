<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Siandalan - Dinas Perhubungan Sulawesi Tengah')</title>
    <meta name="description" content="Sistem Informasi Dinas Perhubungan Provinsi Sulawesi Tengah">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0c4da2;
            --primary-dark: #083a7a;
            --primary-light: #1a6fd4;
            --accent: #f0b429;
            --accent-dark: #d99e1e;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f0f4f8;
            overflow-x: hidden;
        }

        /* ========== SPLIT LAYOUT ========== */
        .auth-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* --- Left Brand Panel --- */
        .brand-panel {
            flex: 0 0 45%;
            max-width: 45%;
            background: linear-gradient(160deg, #0a3d8f 0%, #0c4da2 30%, #1565c0 60%, #0d47a1 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 60px 40px;
        }

        /* Decorative elements */
        .brand-panel::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(240, 180, 41, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 6s ease-in-out infinite;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 8s ease-in-out infinite reverse;
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.6; }
            50% { transform: scale(1.15); opacity: 1; }
        }

        /* Grid pattern */
        .brand-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        /* Floating dots */
        .floating-dot {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(240, 180, 41, 0.4);
            border-radius: 50%;
            animation: floatDot 12s ease-in-out infinite;
        }
        .floating-dot:nth-child(1) { top: 15%; left: 20%; animation-delay: 0s; }
        .floating-dot:nth-child(2) { top: 70%; left: 75%; animation-delay: 3s; }
        .floating-dot:nth-child(3) { top: 40%; left: 85%; animation-delay: 6s; }
        .floating-dot:nth-child(4) { top: 80%; left: 15%; animation-delay: 2s; }
        .floating-dot:nth-child(5) { top: 25%; left: 60%; animation-delay: 4s; }

        @keyframes floatDot {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.4; }
            50% { transform: translateY(-20px) scale(1.5); opacity: 0.8; }
        }

        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeSlideUp 0.8s ease-out;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-logo-container {
            margin-bottom: 28px;
        }

        .brand-logo-img {
            width: 110px;
            height: 110px;
            object-fit: contain;
            filter: drop-shadow(0 8px 24px rgba(0,0,0,0.3));
            animation: logoFloat 4s ease-in-out infinite;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            padding: 10px;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .brand-title {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.35;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .brand-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 400;
            letter-spacing: 0.02em;
        }

        .brand-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent-dark));
            border-radius: 2px;
            margin: 20px auto;
        }

        .brand-tagline {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            font-style: italic;
            margin-top: 10px;
        }

        /* --- Right Form Panel --- */
        .form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #f8fafc;
            position: relative;
        }

        .form-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--accent), var(--primary), var(--accent));
        }

        .form-container {
            width: 100%;
            max-width: 440px;
            animation: cardAppear 0.6s ease-out 0.2s both;
        }

        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ========== FORM CARD ========== */
        .auth-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 44px 36px;
            box-shadow:
                0 4px 6px rgba(0,0,0,0.04),
                0 10px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.04);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 32px;
        }

        /* Mobile-only logo in form */
        .auth-mobile-logo {
            display: none;
        }

        .auth-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .auth-header p {
            font-size: 14px;
            color: #64748b;
        }

        /* ========== FORM ELEMENTS ========== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.25s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(12, 77, 162, 0.08);
        }

        .form-group input::placeholder {
            color: #94a3b8;
        }

        .form-group input.is-invalid {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .form-group input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        .error-message {
            font-size: 12px;
            color: #ef4444;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            padding: 4px;
            display: flex;
            align-items: center;
            transition: color 0.2s;
            font-size: 18px;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        /* ========== FORM OPTIONS ========== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #475569;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        /* ========== BUTTONS ========== */
        .btn-auth {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(12, 77, 162, 0.3);
            letter-spacing: 0.04em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-auth:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(12, 77, 162, 0.35);
        }

        .btn-auth:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(12, 77, 162, 0.25);
        }

        /* ========== ALERT ========== */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ========== FOOTER ========== */
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #64748b;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .auth-footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* ========== RESPONSIVE ========== */

        /* Tablet */
        @media (max-width: 991px) {
            .brand-panel {
                flex: 0 0 40%;
                max-width: 40%;
                padding: 40px 30px;
            }

            .brand-logo-img {
                width: 90px;
                height: 90px;
            }

            .brand-title {
                font-size: 17px;
            }

            .auth-card {
                padding: 36px 28px;
            }
        }

        /* Mobile */
        @media (max-width: 767px) {
            .auth-wrapper {
                flex-direction: column;
            }

            .brand-panel {
                flex: none;
                max-width: 100%;
                width: 100%;
                padding: 36px 24px 28px;
                min-height: auto;
            }

            .brand-logo-img {
                width: 72px;
                height: 72px;
                padding: 8px;
            }

            .brand-title {
                font-size: 15px;
            }

            .brand-subtitle {
                font-size: 12px;
            }

            .brand-divider {
                margin: 14px auto;
            }

            .brand-tagline {
                font-size: 11px;
            }

            .brand-logo-container {
                margin-bottom: 16px;
            }

            .form-panel {
                padding: 24px 16px;
            }

            .form-panel::before {
                display: none;
            }

            .auth-card {
                padding: 28px 20px;
                border-radius: 16px;
            }

            .auth-header h1 {
                font-size: 20px;
            }

            .form-group input {
                padding: 11px 14px;
                font-size: 14px;
            }

            .btn-auth {
                padding: 13px;
                font-size: 14px;
            }
        }

        /* Small mobile */
        @media (max-width: 374px) {
            .brand-panel {
                padding: 28px 16px 22px;
            }

            .brand-logo-img {
                width: 60px;
                height: 60px;
            }

            .brand-title {
                font-size: 13px;
            }

            .auth-card {
                padding: 24px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- Left Brand Panel -->
        <div class="brand-panel">
            <div class="brand-grid"></div>
            <div class="floating-dot"></div>
            <div class="floating-dot"></div>
            <div class="floating-dot"></div>
            <div class="floating-dot"></div>
            <div class="floating-dot"></div>

            <div class="brand-content">
                <div class="brand-logo-container">
                    <img src="{{ asset('images/dishub_logo.png') }}" alt="Logo Dinas Perhubungan" class="brand-logo-img">
                </div>
                <h2 class="brand-title">Dinas Perhubungan<br>Provinsi Sulawesi Tengah</h2>
                <div class="brand-divider"></div>
                <p class="brand-subtitle">Sistem Informasi Andalalin</p>
                <p class="brand-tagline">"Melayani dengan Profesional dan Transparan"</p>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="form-panel">
            <div class="form-container">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>

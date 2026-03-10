<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Lokasi - Siandalan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2D336B;
            --primary-dark: #1e2249;
            --accent: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f0f2f5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Hero Banner */
        .hero-banner {
            width: 100%;
            max-width: 580px;
            height: 220px;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(135deg, var(--primary) 0%, #1a1f4e 50%, #0d1136 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(245,158,11,0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(59,130,246,0.1) 0%, transparent 50%);
        }
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.05;
            background-image:
                linear-gradient(30deg, #fff 12%, transparent 12.5%, transparent 87%, #fff 87.5%, #fff),
                linear-gradient(150deg, #fff 12%, transparent 12.5%, transparent 87%, #fff 87.5%, #fff),
                linear-gradient(30deg, #fff 12%, transparent 12.5%, transparent 87%, #fff 87.5%, #fff),
                linear-gradient(150deg, #fff 12%, transparent 12.5%, transparent 87%, #fff 87.5%, #fff);
            background-size: 80px 140px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .hero-logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .hero-logo i { font-size: 42px; color: var(--accent); }
        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .hero-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* Badge PEMDA */
        .badge-pemda {
            position: absolute;
            top: 16px;
            right: 16px;
            background: var(--accent);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 1px;
            z-index: 5;
            box-shadow: 0 2px 8px rgba(245,158,11,0.4);
        }

        /* Card Form */
        .card-form {
            width: 100%;
            max-width: 580px;
            background: #fff;
            border-radius: 0 0 20px 20px;
            padding: 36px 36px 28px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .card-form-title {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 4px;
        }
        .card-form-desc {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 28px;
            line-height: 1.5;
        }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }
        .form-select-custom {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            color: #0f172a;
            background: #fff;
            transition: all 0.2s;
            appearance: auto;
            cursor: pointer;
        }
        .form-select-custom:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(45,51,107,0.1);
        }
        .form-select-custom:disabled {
            background: #f8fafc;
            color: #64748b;
            cursor: not-allowed;
        }

        .btn-lanjutkan {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 28px;
            letter-spacing: 0.5px;
        }
        .btn-lanjutkan:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(45,51,107,0.35);
        }
        .btn-lanjutkan:active { transform: translateY(0); }
        .btn-lanjutkan:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .form-group { margin-bottom: 20px; }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        .divider span {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 20px;
        }
        .info-box i { color: #0284c7; font-size: 16px; flex-shrink: 0; margin-top: 1px; }
        .info-box p { font-size: 12px; color: #0369a1; margin: 0; line-height: 1.5; }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #94a3b8;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 16px;
            color: #b91c1c;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 640px) {
            .hero-banner { height: 180px; border-radius: 0; }
            .card-form { border-radius: 0; padding: 28px 20px 20px; }
            .hero-title { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="hero-banner">
        <span class="badge-pemda">PEMDA</span>
        <div class="hero-pattern"></div>
        <div class="hero-content">
            <div class="hero-logo">
                <i class="bi bi-globe-asia-australia"></i>
            </div>
            <div class="hero-title">SIANDALAN</div>
            <div class="hero-subtitle">Pemerintah Daerah</div>
        </div>
    </div>

    <div class="card-form">
        <h1 class="card-form-title">Pemerintah Daerah</h1>
        <p class="card-form-desc">Untuk dijalan provinsi Kabupaten dan Kota<br>Pilih area Siandalan yang ingin Anda akses.</p>

        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('pemohon.lokasi.store') }}" id="formLokasi">
            @csrf

            <div class="form-group">
                <label class="form-label-custom">Area Siandalan Provinsi :</label>
                <select class="form-select-custom" disabled>
                    <option selected>Sulawesi Tengah</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label-custom">Area Siandalan Kabupaten / Kota :</label>
                <select name="kabupaten_id" class="form-select-custom" id="selectKabupaten" required>
                    <option value="">-- Pilih Kabupaten / Kota --</option>
                    @foreach($kabupatenList as $kab)
                        <option value="{{ $kab->id }}" {{ old('kabupaten_id') == $kab->id ? 'selected' : '' }}>
                            {{ $kab->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-lanjutkan" id="btnLanjutkan" disabled>
                <i class="bi bi-arrow-right-circle-fill"></i>
                Lanjutkan
            </button>
        </form>

        <div class="info-box">
            <i class="bi bi-info-circle-fill"></i>
            <p>Pilih lokasi kabupaten/kota tempat proyek Anda berada. Lokasi ini akan digunakan sebagai wilayah pengajuan Andalalin.</p>
        </div>

        <div class="footer-text">
            &copy; {{ date('Y') }} Dinas Perhubungan Provinsi Sulawesi Tengah
        </div>
    </div>

    <script>
        const select = document.getElementById('selectKabupaten');
        const btn = document.getElementById('btnLanjutkan');

        select.addEventListener('change', function () {
            btn.disabled = !this.value;
        });

        // Check initial state
        if (select.value) btn.disabled = false;
    </script>
</body>
</html>

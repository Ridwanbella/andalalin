<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} — Laravel {{ $version }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(168, 85, 247, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(236, 72, 153, 0.08) 0%, transparent 60%);
            animation: bgPulse 8s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes bgPulse {
            0%   { opacity: 0.7; transform: scale(1); }
            100% { opacity: 1;   transform: scale(1.05); }
        }

        .container {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 2rem;
            max-width: 720px;
            width: 100%;
        }

        /* Logo / Icon */
        .icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 96px;
            height: 96px;
            border-radius: 28px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.4);
            margin-bottom: 2rem;
            animation: float 4s ease-in-out infinite;
        }
        .icon-wrap svg { width: 48px; height: 48px; fill: white; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-10px); }
        }

        h1 {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #a5b4fc 0%, #f0abfc 50%, #f9a8d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.2s;
        }

        .tagline {
            font-size: 1.15rem;
            color: #94a3b8;
            margin-bottom: 2.5rem;
            line-height: 1.7;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.4s;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Badges */
        .badges {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.6s;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .badge:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }
        .badge .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
        }
        .badge.green .dot  { background: #4ade80; box-shadow: 0 0 8px #4ade80; }
        .badge.blue .dot   { background: #60a5fa; box-shadow: 0 0 8px #60a5fa; }
        .badge.purple .dot { background: #c084fc; box-shadow: 0 0 8px #c084fc; }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 2.5rem;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 0.8s;
        }

        .card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            cursor: default;
        }
        .card:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(165,180,252,0.3);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(99,102,241,0.2);
        }
        .card-icon { font-size: 2rem; margin-bottom: 0.75rem; }
        .card-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 0.25rem;
        }
        .card-desc { font-size: 0.78rem; color: #64748b; line-height: 1.5; }

        /* CTA button */
        .cta {
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 1s;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 2rem;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(99,102,241,0.35);
        }
        .btn:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 12px 40px rgba(99,102,241,0.5);
        }

        .footer {
            margin-top: 3rem;
            font-size: 0.75rem;
            color: #334155;
            opacity: 0;
            animation: fadeUp 0.8s ease forwards 1.1s;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="icon-wrap">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M.81 8.77c-.47 1.3-.72 2.7-.72 4.17 0 5.35 3.52 9.9 8.39 11.43L.81 8.77zm.65-1.86l8.92 24.41c-1.17-.17-2.3-.5-3.35-.97L1.46 6.91zM12 0C5.37 0 0 5.37 0 12c0 .34.01.68.04 1.01L12.81 0H12zm9.54 3.54A11.94 11.94 0 0 0 12 0h-.81l8.93 24.41c.47-.3.91-.64 1.33-1.01L21.54 3.54zM12 24c2.09 0 4.07-.54 5.79-1.49L12 6.73 6.21 22.51A11.9 11.9 0 0 0 12 24zm9.19-4.54c1.83-2.03 2.94-4.72 2.94-7.65 0-1.47-.25-2.87-.72-4.17L16.2 19.04c1.09-.96 2.03-2.1 2.99-3.58z"/>
            </svg>
        </div>

        <h1>Halo, {{ $name }}! 👋</h1>

        <p class="tagline">
            Project Laravel kamu sudah berhasil dijalankan.<br>
            Saatnya mulai membangun sesuatu yang luar biasa! 🚀
        </p>

        <div class="badges">
            <div class="badge green">
                <div class="dot"></div>
                Laravel {{ $version }}
            </div>
            <div class="badge blue">
                <div class="dot"></div>
                PHP {{ $php }}
            </div>
            <div class="badge purple">
                <div class="dot"></div>
                Server Running
            </div>
        </div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">🛣️</div>
                <div class="card-title">Routes</div>
                <div class="card-desc">Definisikan URL di <code>routes/web.php</code></div>
            </div>
            <div class="card">
                <div class="card-icon">🎨</div>
                <div class="card-title">Views</div>
                <div class="card-desc">Blade templates di <code>resources/views/</code></div>
            </div>
            <div class="card">
                <div class="card-icon">⚙️</div>
                <div class="card-title">Models</div>
                <div class="card-desc">Eloquent ORM di <code>app/Models/</code></div>
            </div>
            <div class="card">
                <div class="card-icon">🗄️</div>
                <div class="card-title">Database</div>
                <div class="card-desc">Migrasi di <code>database/migrations/</code></div>
            </div>
        </div>

        <div class="cta">
            <a href="/" class="btn">
                ← Kembali ke Welcome Page
            </a>
        </div>

        <div class="footer">
            Laravel {{ $version }} · PHP {{ $php }} · Laragon · {{ date('Y') }}
        </div>
    </div>
</body>
</html>

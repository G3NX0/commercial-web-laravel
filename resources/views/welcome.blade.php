<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Nexus') }} - Modern Business Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --color-background: #050505;
            --color-surface: #111111;
            --color-contrast: #f9fafb;
            --color-muted: rgba(255, 255, 255, 0.7);
            --color-accent: #f5f5f5;
            --glass-border: rgba(255, 255, 255, 0.08);
            --glass-bg: linear-gradient(135deg, rgba(15, 15, 15, 0.95), rgba(26, 26, 26, 0.78));
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--color-background);
            color: var(--color-contrast);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .gradient-bg {
            position: relative;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.12), transparent 55%),
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.08), transparent 45%),
                linear-gradient(135deg, #0a0a0a 0%, #141414 55%, #050505 100%);
        }

        .glass-effect {
            background: var(--glass-bg);
            border-bottom: 1px solid var(--glass-border);
            backdrop-filter: blur(18px);
            transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .navbar-scrolled {
            background: rgba(10, 10, 10, 0.95);
            border-color: rgba(255, 255, 255, 0.05);
            box-shadow: 0 12px 45px rgba(0, 0, 0, 0.55);
        }

        .logo-text {
            background: linear-gradient(90deg, #ffffff 0%, #d4d4d4 50%, #f9fafb 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s ease-in-out infinite;
            letter-spacing: 0.06em;
        }

        .nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            letter-spacing: 0.02em;
            color: rgba(255, 255, 255, 0.72);
            padding: 0.25rem 0;
            transition: color 0.25s ease;
        }

        .nav-link span {
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            inset: auto 0 -0.4rem;
            height: 2px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0));
            opacity: 0;
            transform: scaleX(0.5);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .nav-link:hover {
            color: #f9fafb;
        }

        .nav-link:hover span {
            background: rgba(255, 255, 255, 0.12);
            color: #f9fafb;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(255, 255, 255, 0.18);
        }

        .nav-link:hover::after {
            opacity: 1;
            transform: scaleX(1);
        }

        #mobile-toggle {
            color: rgba(255, 255, 255, 0.82);
            transition: color 0.3s ease, transform 0.3s ease;
        }

        #mobile-toggle:hover {
            color: #f9fafb;
            transform: scale(1.1);
        }

        .mobile-menu-item {
            transform: translateY(-8px);
            opacity: 0;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .mobile-menu-item.show {
            transform: translateY(0);
            opacity: 1;
        }

        .mobile-menu-item:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .mobile-menu-item span {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.35rem 0.5rem;
            border-radius: 0.75rem;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .mobile-menu-item:hover span {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-18px); }
        }

        @keyframes shimmer {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .btn-primary,
        .btn-secondary {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.9rem 2.75rem;
            border-radius: 9999px;
            font-weight: 600;
            letter-spacing: 0.02em;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ffffff, #d4d4d4);
            color: #0f0f0f;
            box-shadow: 0 16px 35px rgba(255, 255, 255, 0.2);
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 10%, rgba(255, 255, 255, 0.45) 35%, transparent 65%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 45px rgba(255, 255, 255, 0.28);
        }

        .btn-primary:hover::after {
            transform: translateX(100%);
        }

        .btn-secondary {
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #f9fafb;
            background: transparent;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.45);
            box-shadow: 0 22px 45px rgba(255, 255, 255, 0.24);
        }

        .dark-card {
            position: relative;
            background: linear-gradient(145deg, rgba(24, 24, 27, 0.92), rgba(12, 12, 12, 0.92));
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem;
            padding: 2rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
            overflow: hidden;
        }

        .dark-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(circle at top, rgba(255, 255, 255, 0.16), transparent 55%);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 0;
        }

        .dark-card:hover {
            transform: translateY(-12px);
            border-color: rgba(255, 255, 255, 0.35);
            box-shadow: 0 28px 65px rgba(255, 255, 255, 0.2);
        }

        .dark-card:hover::before {
            opacity: 1;
        }

        .dark-card > * {
            position: relative;
            z-index: 1;
        }

        .icon-badge {
            position: relative;
            width: 4rem;
            height: 4rem;
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(39, 39, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .dark-card:hover .icon-badge {
            transform: translateY(-4px);
        }

        .icon-badge::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            border: 1px solid rgba(255, 255, 255, 0.25);
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .dark-card:hover .icon-badge::after {
            opacity: 1;
            transform: scale(1.05);
        }

        .feature-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(39, 39, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
        }

        .slide-in {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .slide-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .stat-card {
            text-align: center;
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: 0.02em;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--color-muted);
            font-size: 0.95rem;
            letter-spacing: 0.03em;
        }

        .testimonial-card {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .avatar {
            width: 3rem;
            height: 3rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(39, 39, 42, 0.7);
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: background 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
        }

        .testimonial-card:hover .avatar {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-3px);
        }

        .process-step {
            position: relative;
            background: linear-gradient(155deg, rgba(24, 24, 27, 0.95), rgba(12, 12, 12, 0.92));
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 1.75rem;
            padding: 2rem 1.5rem;
            transition: transform 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease;
            overflow: hidden;
        }

        .process-step::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            border: 1px solid rgba(255, 255, 255, 0.22);
            opacity: 0;
            transform: scale(0.92);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .process-step:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 255, 255, 0.32);
            box-shadow: 0 22px 55px rgba(255, 255, 255, 0.2);
        }

        .process-step:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .step-number {
            width: 5rem;
            height: 5rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(24, 24, 27, 0.82);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
            color: #f9fafb;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            margin: 0 auto 1.5rem;
            transition: border-color 0.3s ease, transform 0.3s ease;
        }

        .process-step:hover .step-number {
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-4px);
        }

        .form-control {
            width: 100%;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #f9fafb;
            padding: 0.9rem 1rem;
            transition: border-color 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }

        .form-control:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.55);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.18);
        }

        textarea.form-control {
            resize: none;
        }

        .hover-lift {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .hover-lift:hover {
            transform: translateY(-12px);
            box-shadow: 0 26px 60px rgba(255, 255, 255, 0.18);
        }

        .footer-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: rgba(255, 255, 255, 0.65);
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .footer-link::after {
            content: '↗';
            font-size: 0.85rem;
            transform: translateY(-2px) scale(0.8);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .footer-link:hover {
            color: #f9fafb;
            transform: translateX(4px);
        }

        .footer-link:hover::after {
            opacity: 1;
            transform: translate(2px, -2px) scale(1);
        }

        .footer-contact li {
            color: rgba(255, 255, 255, 0.72);
        }

        .footer-contact li strong {
            color: #f9fafb;
        }

        @media (min-width: 768px) {
            .process-step::after {
                content: '';
                position: absolute;
                top: 50%;
                right: -3.5rem;
                width: 3.5rem;
                height: 1px;
                background: linear-gradient(90deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0.05));
            }

            .process-step:last-child::after {
                display: none;
            }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <nav id="navbar" class="fixed top-0 w-full z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold logo-text">Nexus</div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="nav-link"><span>Beranda</span></a>
                    <a href="#services" class="nav-link"><span>Layanan</span></a>
                    <a href="#about" class="nav-link"><span>Tentang</span></a>
                    <a href="#contact" class="nav-link"><span>Kontak</span></a>
                </div>
                <button id="mobile-toggle" class="md:hidden transform transition-transform" type="button">
                    <svg class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-2 overflow-hidden">
                <a href="#home" class="mobile-menu-item block rounded-lg px-4 py-2 text-white transition-all"><span>Beranda</span></a>
                <a href="#services" class="mobile-menu-item block rounded-lg px-4 py-2 text-white transition-all"><span>Layanan</span></a>
                <a href="#about" class="mobile-menu-item block rounded-lg px-4 py-2 text-white transition-all"><span>Tentang</span></a>
                <a href="#contact" class="mobile-menu-item block rounded-lg px-4 py-2 text-white transition-all"><span>Kontak</span></a>
            </div>
        </div>
    </nav>

    <section id="home" class="gradient-bg min-h-screen flex items-center relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="floating-animation absolute top-20 left-10 w-20 h-20 bg-white bg-opacity-10 rounded-full"></div>
            <div class="floating-animation absolute top-40 right-20 w-32 h-32 bg-white bg-opacity-5 rounded-full" style="animation-delay: -2s;"></div>
            <div class="floating-animation absolute bottom-20 left-1/4 w-16 h-16 bg-white bg-opacity-10 rounded-full" style="animation-delay: -4s;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-20 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="slide-in">
                    <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                        Solusi
                        <span class="block text-gray-300">Bisnis Modern</span>
                    </h1>
                    <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                        Transformasi digital yang mengubah cara Anda berbisnis. Inovasi, efisiensi, dan pertumbuhan dalam satu platform.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#contact" class="btn-primary w-full sm:w-auto">
                            Mulai Sekarang
                        </a>
                        <a href="#services" class="btn-secondary w-full sm:w-auto">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="slide-in">
                    <div class="relative">
                        <div class="glass-effect rounded-3xl p-8 hover-lift">
                            <svg class="w-full h-64" viewBox="0 0 400 300" fill="none">
                                <rect x="50" y="50" width="300" height="200" rx="20" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
                                <circle cx="120" cy="120" r="30" fill="rgba(255,255,255,0.2)"/>
                                <rect x="180" y="100" width="120" height="40" rx="20" fill="rgba(255,255,255,0.2)"/>
                                <rect x="180" y="160" width="80" height="20" rx="10" fill="rgba(255,255,255,0.15)"/>
                                <rect x="180" y="190" width="100" height="20" rx="10" fill="rgba(255,255,255,0.15)"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="py-20 bg-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 slide-in">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Layanan Kami</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Solusi komprehensif untuk mengoptimalkan bisnis Anda di era digital
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="slide-in dark-card">
                    <div class="icon-badge">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Konsultasi Strategis</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Analisis mendalam dan strategi bisnis yang tepat sasaran untuk mengoptimalkan pertumbuhan perusahaan Anda.
                    </p>
                </div>

                <div class="slide-in dark-card">
                    <div class="icon-badge">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Otomasi Proses</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Implementasi sistem otomatis yang meningkatkan efisiensi operasional dan mengurangi biaya operasional.
                    </p>
                </div>

                <div class="slide-in dark-card">
                    <div class="icon-badge">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Transformasi Digital</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Migrasi ke platform digital modern dengan teknologi terdepan untuk meningkatkan daya saing bisnis.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 slide-in">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Pencapaian Kami</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Angka-angka yang membuktikan dedikasi kami dalam memberikan solusi terbaik
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="slide-in dark-card stat-card">
                    <div class="icon-badge mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-value">500+</div>
                    <div class="stat-label">Klien Puas</div>
                </div>

                <div class="slide-in dark-card stat-card">
                    <div class="icon-badge mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                    </div>
                    <div class="stat-value">1000+</div>
                    <div class="stat-label">Proyek Selesai</div>
                </div>

                <div class="slide-in dark-card stat-card">
                    <div class="icon-badge mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-value">10+</div>
                    <div class="stat-label">Tahun Pengalaman</div>
                </div>

                <div class="slide-in dark-card stat-card">
                    <div class="icon-badge mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-value">98%</div>
                    <div class="stat-label">Tingkat Kepuasan</div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-20 bg-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="slide-in">
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                        Mengapa Memilih Nexus?
                    </h2>
                    <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                        Dengan pengalaman lebih dari 10 tahun, kami telah membantu ratusan perusahaan mencapai transformasi digital yang sukses.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="feature-icon mt-1">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-2">Tim Ahli Berpengalaman</h4>
                                <p class="text-gray-300">Profesional bersertifikat dengan keahlian di berbagai industri</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="feature-icon mt-1">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-2">Solusi Kustomisasi</h4>
                                <p class="text-gray-300">Setiap solusi dirancang khusus sesuai kebutuhan bisnis Anda</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="feature-icon mt-1">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-2">Support 24/7</h4>
                                <p class="text-gray-300">Dukungan teknis dan konsultasi tersedia kapan saja Anda butuhkan</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="feature-icon mt-1">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-2">Garansi Kualitas</h4>
                                <p class="text-gray-300">Jaminan kualitas terbaik dengan standar internasional</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide-in">
                    <div class="relative">
                        <div class="dark-card">
                            <div class="text-center text-white mb-8">
                                <h3 class="text-2xl font-bold mb-4">Trusted by Industry Leaders</h3>
                                <p class="text-gray-300">Dipercaya oleh perusahaan-perusahaan terkemuka</p>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-white text-center">
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">EN</div>
                                    <div class="text-sm text-gray-300 mt-2">Enterprise</div>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">MF</div>
                                    <div class="text-sm text-gray-300 mt-2">Manufacturing</div>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">BN</div>
                                    <div class="text-sm text-gray-300 mt-2">Banking</div>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">HC</div>
                                    <div class="text-sm text-gray-300 mt-2">Healthcare</div>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">ED</div>
                                    <div class="text-sm text-gray-300 mt-2">Education</div>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-800/60 border border-gray-700/40 transition-transform duration-300 hover:-translate-y-1 hover:border-white/40">
                                    <div class="text-lg font-bold">EC</div>
                                    <div class="text-sm text-gray-300 mt-2">E-commerce</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 slide-in">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Apa Kata Klien Kami</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Testimoni dari klien-klien yang telah merasakan manfaat solusi digital kami
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="slide-in dark-card testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="avatar mr-4">
                            AS
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Ahmad Santoso</h4>
                            <p class="text-gray-300 text-sm">CEO, TechCorp Indonesia</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-4">
                        "Nexus berhasil mentransformasi sistem lama kami menjadi platform digital yang modern. Efisiensi operasional meningkat 300% dalam 6 bulan."
                    </p>
                    <div class="flex text-yellow-400" aria-label="Rating: 5 dari 5">
                        <span>⭐⭐⭐⭐⭐</span>
                    </div>
                </div>

                <div class="slide-in dark-card testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="avatar mr-4">
                            SR
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Sari Rahayu</h4>
                            <p class="text-gray-300 text-sm">Director, Global Retail</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-4">
                        "Tim yang sangat profesional dan responsif. Mereka memahami kebutuhan bisnis kami dan memberikan solusi yang tepat sasaran."
                    </p>
                    <div class="flex text-yellow-400" aria-label="Rating: 5 dari 5">
                        <span>⭐⭐⭐⭐⭐</span>
                    </div>
                </div>

                <div class="slide-in dark-card testimonial-card">
                    <div class="flex items-center mb-6">
                        <div class="avatar mr-4">
                            BP
                        </div>
                        <div>
                            <h4 class="font-semibold text-white">Budi Pratama</h4>
                            <p class="text-gray-300 text-sm">CTO, FinanceMax</p>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed mb-4">
                        "Implementasi yang sangat smooth dan support yang luar biasa. ROI yang kami dapatkan melebihi ekspektasi awal."
                    </p>
                    <div class="flex text-yellow-400" aria-label="Rating: 5 dari 5">
                        <span>⭐⭐⭐⭐⭐</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 slide-in">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Proses Kerja Kami</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Metodologi yang terbukti untuk menghasilkan solusi digital terbaik
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="slide-in process-step text-center">
                    <div class="step-number">1</div>
                    <h3 class="text-xl font-bold text-white mb-4">Analisis</h3>
                    <p class="text-gray-300">Memahami kebutuhan bisnis dan tantangan yang dihadapi</p>
                </div>

                <div class="slide-in process-step text-center">
                    <div class="step-number">2</div>
                    <h3 class="text-xl font-bold text-white mb-4">Perencanaan</h3>
                    <p class="text-gray-300">Merancang strategi dan roadmap implementasi yang detail</p>
                </div>

                <div class="slide-in process-step text-center">
                    <div class="step-number">3</div>
                    <h3 class="text-xl font-bold text-white mb-4">Implementasi</h3>
                    <p class="text-gray-300">Mengembangkan dan mengimplementasikan solusi sesuai rencana</p>
                </div>

                <div class="slide-in process-step text-center">
                    <div class="step-number">4</div>
                    <h3 class="text-xl font-bold text-white mb-4">Optimasi</h3>
                    <p class="text-gray-300">Monitoring, evaluasi, dan perbaikan berkelanjutan</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-20 gradient-bg">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 slide-in">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Mari Berkolaborasi</h2>
                <p class="text-xl text-gray-300">
                    Siap untuk mengubah bisnis Anda? Hubungi kami untuk konsultasi gratis
                </p>
            </div>

            <div class="slide-in">
                <form class="glass-effect rounded-3xl p-8 space-y-6" onsubmit="handleSubmit(event)">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-white font-medium mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" required class="form-control" placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label for="email" class="block text-white font-medium mb-2">Email</label>
                            <input type="email" id="email" name="email" required class="form-control" placeholder="email@contoh.com">
                        </div>
                    </div>

                    <div>
                        <label for="company" class="block text-white font-medium mb-2">Perusahaan</label>
                        <input type="text" id="company" name="company" class="form-control" placeholder="Nama perusahaan Anda">
                    </div>

                    <div>
                        <label for="message" class="block text-white font-medium mb-2">Pesan</label>
                        <textarea id="message" name="message" rows="5" required class="form-control" placeholder="Ceritakan tentang proyek atau kebutuhan bisnis Anda..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-2xl font-bold mb-4">Nexus</div>
                    <p class="text-gray-400 leading-relaxed">
                        Transformasi digital yang mengubah cara Anda berbisnis dengan inovasi dan teknologi terdepan.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#services" class="footer-link">Konsultasi Strategis</a></li>
                        <li><a href="#services" class="footer-link">Otomasi Proses</a></li>
                        <li><a href="#services" class="footer-link">Transformasi Digital</a></li>
                        <li><a href="#services" class="footer-link">Support &amp; Maintenance</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#about" class="footer-link">Tentang Kami</a></li>
                        <li><a href="#about" class="footer-link">Tim</a></li>
                        <li><a href="#contact" class="footer-link">Karir</a></li>
                        <li><a href="#home" class="footer-link">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="footer-contact space-y-2">
                        <li><strong>Email</strong> hello@nexus.com</li>
                        <li><strong>Telepon</strong> +62 21 1234 5678</li>
                        <li><strong>Alamat</strong> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; {{ now()->year }} Nexus. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (!navbar) return;

            if (window.pageYOffset > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Mobile menu toggle with animation
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');

        function closeMobileMenu() {
            if (!mobileMenu) return;
            mobileMenu.classList.add('hidden');
            mobileMenuItems.forEach(item => item.classList.remove('show'));
            if (mobileToggle) {
                const icon = mobileToggle.querySelector('svg');
                if (icon) icon.style.transform = 'rotate(0deg)';
            }
        }

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');

                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenuItems.forEach((item, index) => {
                        setTimeout(() => item.classList.add('show'), index * 100);
                    });

                    const icon = mobileToggle.querySelector('svg');
                    if (icon) icon.style.transform = 'rotate(90deg)';
                } else {
                    closeMobileMenu();
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', event => {
                const targetId = anchor.getAttribute('href');
                const target = targetId ? document.querySelector(targetId) : null;
                if (!target) return;

                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                closeMobileMenu();
            });
        });

        // Intersection Observer for animations
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, observerOptions);

        document.querySelectorAll('.slide-in').forEach(element => observer.observe(element));

        // Form submission handler
        function handleSubmit(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const name = formData.get('name');

            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
            successDiv.innerHTML = `
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Terima kasih ${name}! Pesan Anda telah terkirim.</span>
                </div>
            `;

            document.body.appendChild(successDiv);

            setTimeout(() => successDiv.classList.remove('translate-x-full'), 100);
            setTimeout(() => {
                successDiv.classList.add('translate-x-full');
                setTimeout(() => successDiv.remove(), 300);
            }, 3000);

            event.target.reset();
        }

        window.handleSubmit = handleSubmit;

        // Add parallax effect to hero section
        window.addEventListener('scroll', () => {
            const parallax = document.querySelector('#home.gradient-bg');
            if (!parallax) return;
            const speed = window.pageYOffset * 0.5;
            parallax.style.transform = `translateY(${speed}px)`;
        });
    </script>
</body>
</html>



<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'RentCar') }} — Rental Mobil Terpercaya</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=dm-serif-display:400i" rel="stylesheet" />

        <style>
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --blue-950: #0a1628;
                --blue-900: #0f2147;
                --blue-700: #1a4fa0;
                --blue-600: #1d5cbf;
                --blue-500: #2563eb;
                --blue-400: #3b82f6;
                --blue-300: #93c5fd;
                --blue-100: #dbeafe;
                --blue-50:  #eff6ff;
                --white:    #ffffff;
                --gray-50:  #f8fafc;
                --gray-100: #f1f5f9;
                --gray-400: #94a3b8;
                --gray-600: #475569;
                --gray-900: #0f172a;
            }

            html { scroll-behavior: smooth; }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background: var(--white);
                color: var(--gray-900);
                min-height: 100vh;
                overflow-x: hidden;
            }

            /* ── NAV ── */
            nav {
                position: fixed; top: 0; left: 0; right: 0; z-index: 100;
                display: flex; align-items: center; justify-content: space-between;
                padding: 1.1rem 4rem;
                background: rgba(255,255,255,0.92);
                backdrop-filter: blur(16px);
                border-bottom: 1px solid var(--blue-100);
                transition: box-shadow 0.3s;
            }
            nav.scrolled { box-shadow: 0 4px 24px rgba(37,99,235,0.08); }

            .nav-logo {
                display: flex; align-items: center; gap: 0.55rem;
                font-size: 1.25rem; font-weight: 800; color: var(--blue-600);
                text-decoration: none; letter-spacing: -0.5px;
            }
            .nav-logo-icon {
                width: 36px; height: 36px;
                background: var(--blue-500);
                border-radius: 10px;
                display: flex; align-items: center; justify-content: center;
            }
            .nav-logo-icon svg { width: 20px; height: 20px; fill: white; }

            .nav-links { display: flex; align-items: center; gap: 2rem; }
            .nav-links a {
                font-size: 0.875rem; font-weight: 600;
                color: var(--gray-600); text-decoration: none;
                transition: color 0.2s;
            }
            .nav-links a:hover { color: var(--blue-600); }

            .nav-actions { display: flex; align-items: center; gap: 0.75rem; }
            .btn-ghost {
                padding: 0.5rem 1.25rem; border-radius: 8px;
                font-size: 0.875rem; font-weight: 600;
                color: var(--blue-600); background: transparent;
                border: 1.5px solid var(--blue-100);
                text-decoration: none; transition: all 0.2s;
                cursor: pointer;
            }
            .btn-ghost:hover { background: var(--blue-50); border-color: var(--blue-300); }
            .btn-primary {
                padding: 0.5rem 1.25rem; border-radius: 8px;
                font-size: 0.875rem; font-weight: 700;
                color: var(--white); background: var(--blue-500);
                border: none; text-decoration: none;
                transition: all 0.2s; cursor: pointer;
            }
            .btn-primary:hover { background: var(--blue-600); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.35); }

            /* ── HERO ── */
            .hero {
                min-height: 100vh;
                display: flex; flex-direction: column; justify-content: center;
                padding: 7rem 4rem 4rem;
                position: relative;
                overflow: hidden;
                background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-900) 50%, #1a3a6e 100%);
            }

            /* decorative circles */
            .hero::before {
                content: '';
                position: absolute; top: -120px; right: -120px;
                width: 600px; height: 600px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(37,99,235,0.25) 0%, transparent 70%);
                pointer-events: none;
            }
            .hero::after {
                content: '';
                position: absolute; bottom: -80px; left: -80px;
                width: 400px; height: 400px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
                pointer-events: none;
            }

            /* grid dots */
            .hero-grid {
                position: absolute; inset: 0; pointer-events: none;
                background-image: radial-gradient(rgba(147,197,253,0.12) 1px, transparent 1px);
                background-size: 36px 36px;
            }

            .hero-content {
                position: relative; z-index: 2;
                max-width: 1200px; margin: 0 auto; width: 100%;
                display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
            }

            .hero-badge {
                display: inline-flex; align-items: center; gap: 0.5rem;
                padding: 0.35rem 0.9rem; border-radius: 100px;
                background: rgba(59,130,246,0.18);
                border: 1px solid rgba(147,197,253,0.3);
                font-size: 0.78rem; font-weight: 700; letter-spacing: 0.06em;
                color: var(--blue-300); text-transform: uppercase;
                margin-bottom: 1.5rem; width: fit-content;
                animation: fadeUp 0.6s ease both;
            }
            .hero-badge span { width: 6px; height: 6px; border-radius: 50%; background: var(--blue-400); }

            .hero h1 {
                font-size: clamp(2.4rem, 4vw, 3.8rem);
                font-weight: 800; line-height: 1.1;
                color: var(--white);
                letter-spacing: -1.5px;
                margin-bottom: 1.25rem;
                animation: fadeUp 0.6s 0.1s ease both;
            }
            .hero h1 em {
                font-family: 'DM Serif Display', Georgia, serif;
                font-style: italic;
                color: var(--blue-300);
            }

            .hero-desc {
                font-size: 1.05rem; line-height: 1.7;
                color: rgba(219,234,254,0.75);
                max-width: 480px; margin-bottom: 2.5rem;
                animation: fadeUp 0.6s 0.2s ease both;
            }

            .hero-cta {
                display: flex; align-items: center; gap: 1rem;
                animation: fadeUp 0.6s 0.3s ease both;
            }
            .btn-hero {
                padding: 0.85rem 2rem; border-radius: 10px;
                font-size: 1rem; font-weight: 700;
                color: var(--white); background: var(--blue-500);
                border: none; cursor: pointer; text-decoration: none;
                transition: all 0.25s;
                box-shadow: 0 8px 24px rgba(37,99,235,0.4);
            }
            .btn-hero:hover { background: var(--blue-400); transform: translateY(-2px); box-shadow: 0 12px 32px rgba(37,99,235,0.5); }
            .btn-hero-outline {
                padding: 0.85rem 2rem; border-radius: 10px;
                font-size: 1rem; font-weight: 600;
                color: var(--blue-200);
                background: rgba(255,255,255,0.06);
                border: 1.5px solid rgba(147,197,253,0.3);
                cursor: pointer; text-decoration: none;
                transition: all 0.25s;
            }
            .btn-hero-outline:hover { background: rgba(255,255,255,0.1); border-color: var(--blue-300); }

            /* car illustration side */
            .hero-visual {
                position: relative; display: flex; justify-content: center; align-items: center;
                animation: fadeUp 0.6s 0.2s ease both;
            }
            .car-card {
                width: 100%; max-width: 460px;
                background: rgba(255,255,255,0.06);
                border: 1px solid rgba(147,197,253,0.18);
                border-radius: 20px;
                padding: 2rem;
                backdrop-filter: blur(12px);
            }
            .car-card-label {
                font-size: 0.75rem; font-weight: 700; letter-spacing: 0.08em;
                text-transform: uppercase; color: var(--blue-300); margin-bottom: 0.5rem;
            }
            .car-card-name {
                font-size: 1.4rem; font-weight: 800; color: white;
                margin-bottom: 0.25rem;
            }
            .car-card-sub { font-size: 0.85rem; color: rgba(219,234,254,0.6); margin-bottom: 1.5rem; }

            /* SVG Car */
            .car-svg-wrap {
                width: 100%; display: flex; justify-content: center;
                margin-bottom: 1.5rem;
            }
            .car-svg-wrap svg { width: 100%; max-width: 380px; filter: drop-shadow(0 20px 40px rgba(37,99,235,0.4)); }

            .car-specs {
                display: grid; grid-template-columns: repeat(3,1fr);
                gap: 0.75rem;
            }
            .spec-item {
                background: rgba(255,255,255,0.05);
                border: 1px solid rgba(147,197,253,0.12);
                border-radius: 10px; padding: 0.75rem;
                text-align: center;
            }
            .spec-val { font-size: 1.05rem; font-weight: 800; color: white; }
            .spec-lbl { font-size: 0.7rem; color: rgba(219,234,254,0.5); margin-top: 2px; }

            /* hero stats */
            .hero-stats {
                margin-top: 3rem;
                display: flex; gap: 2.5rem;
                animation: fadeUp 0.6s 0.4s ease both;
            }
            .stat-item { }
            .stat-num {
                font-size: 1.75rem; font-weight: 800; color: white;
                letter-spacing: -1px; line-height: 1;
            }
            .stat-lbl { font-size: 0.78rem; color: rgba(219,234,254,0.55); margin-top: 4px; }

            /* ── SEARCH BAR ── */
            .search-section {
                background: var(--white);
                padding: 0 4rem;
                position: relative; z-index: 10;
                margin-top: -2px;
            }
            .search-box {
                max-width: 1200px; margin: 0 auto;
                transform: translateY(-50%);
                background: white;
                border-radius: 16px;
                box-shadow: 0 20px 60px rgba(15,33,71,0.15);
                padding: 1.75rem 2rem;
                border: 1px solid var(--blue-100);
            }
            .search-label {
                font-size: 0.7rem; font-weight: 700; letter-spacing: 0.08em;
                text-transform: uppercase; color: var(--blue-500); margin-bottom: 1rem;
            }
            .search-fields {
                display: grid; grid-template-columns: 1fr 1fr 1fr auto;
                gap: 1rem; align-items: end;
            }
            .field-group label {
                display: block; font-size: 0.75rem; font-weight: 600;
                color: var(--gray-600); margin-bottom: 0.4rem;
            }
            .field-group input, .field-group select {
                width: 100%; padding: 0.7rem 0.9rem;
                border: 1.5px solid var(--blue-100);
                border-radius: 8px; font-size: 0.9rem;
                font-family: inherit; color: var(--gray-900);
                outline: none; transition: border 0.2s;
                background: var(--gray-50);
            }
            .field-group input:focus, .field-group select:focus { border-color: var(--blue-400); background: white; }
            .btn-search {
                padding: 0.7rem 1.75rem; border-radius: 8px;
                font-size: 0.9rem; font-weight: 700;
                color: white; background: var(--blue-500);
                border: none; cursor: pointer;
                display: flex; align-items: center; gap: 0.5rem;
                white-space: nowrap; transition: all 0.2s;
            }
            .btn-search:hover { background: var(--blue-600); box-shadow: 0 6px 20px rgba(37,99,235,0.35); }
            .btn-search svg { width: 16px; height: 16px; }

            /* ── SECTION COMMON ── */
            section { padding: 5rem 4rem; }
            .section-inner { max-width: 1200px; margin: 0 auto; }
            .section-tag {
                font-size: 0.72rem; font-weight: 700; letter-spacing: 0.1em;
                text-transform: uppercase; color: var(--blue-500);
                margin-bottom: 0.6rem;
            }
            .section-title {
                font-size: clamp(1.8rem, 3vw, 2.5rem);
                font-weight: 800; letter-spacing: -1px;
                color: var(--blue-950); line-height: 1.15;
            }
            .section-title em {
                font-family: 'DM Serif Display', serif;
                font-style: italic; color: var(--blue-500);
            }
            .section-sub {
                font-size: 1rem; color: var(--gray-600);
                margin-top: 0.75rem; max-width: 500px; line-height: 1.65;
            }

            /* ── FLEET ── */
            .fleet { background: var(--gray-50); }
            .fleet-head {
                display: flex; justify-content: space-between; align-items: flex-end;
                margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;
            }
            .fleet-filters {
                display: flex; gap: 0.5rem;
            }
            .filter-btn {
                padding: 0.45rem 1.1rem; border-radius: 100px;
                font-size: 0.8rem; font-weight: 600;
                border: 1.5px solid var(--blue-100);
                background: white; color: var(--gray-600);
                cursor: pointer; transition: all 0.2s;
            }
            .filter-btn:hover, .filter-btn.active {
                background: var(--blue-500); color: white; border-color: var(--blue-500);
            }

            .fleet-grid {
                display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;
            }
            .car-item {
                background: white; border-radius: 16px;
                border: 1px solid var(--blue-100);
                overflow: hidden; transition: all 0.3s;
                cursor: pointer;
            }
            .car-item:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(37,99,235,0.12); border-color: var(--blue-300); }
            .car-item-img {
                padding: 1.5rem 1.5rem 0.5rem;
                background: linear-gradient(135deg, var(--blue-50) 0%, var(--blue-100) 100%);
                display: flex; justify-content: center;
            }
            .car-item-img svg { width: 100%; max-width: 220px; height: auto; }
            .car-item-body { padding: 1.25rem; }
            .car-type { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--blue-400); }
            .car-name { font-size: 1.05rem; font-weight: 800; color: var(--blue-950); margin: 0.25rem 0 0.75rem; }
            .car-features { display: flex; gap: 1rem; margin-bottom: 1rem; }
            .car-feat { font-size: 0.75rem; color: var(--gray-600); display: flex; align-items: center; gap: 0.3rem; }
            .car-feat svg { width: 13px; height: 13px; color: var(--blue-400); }
            .car-footer { display: flex; align-items: center; justify-content: space-between; }
            .car-price { font-size: 1.05rem; font-weight: 800; color: var(--blue-600); }
            .car-price span { font-size: 0.7rem; font-weight: 500; color: var(--gray-400); }
            .btn-rent {
                padding: 0.45rem 1.1rem; border-radius: 8px;
                font-size: 0.78rem; font-weight: 700;
                color: var(--blue-600); background: var(--blue-50);
                border: 1.5px solid var(--blue-100);
                cursor: pointer; transition: all 0.2s;
                text-decoration: none;
            }
            .btn-rent:hover { background: var(--blue-500); color: white; border-color: var(--blue-500); }

            /* ── HOW IT WORKS ── */
            .how { background: white; }
            .steps-grid {
                display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem;
                margin-top: 3rem;
            }
            .step-card {
                padding: 1.75rem;
                border: 1px solid var(--blue-100);
                border-radius: 16px; position: relative;
                transition: all 0.3s;
            }
            .step-card:hover { border-color: var(--blue-300); box-shadow: 0 8px 30px rgba(37,99,235,0.1); }
            .step-num {
                width: 48px; height: 48px; border-radius: 12px;
                background: var(--blue-500); color: white;
                font-size: 1.15rem; font-weight: 800;
                display: flex; align-items: center; justify-content: center;
                margin-bottom: 1.25rem;
            }
            .step-title { font-size: 1rem; font-weight: 800; color: var(--blue-950); margin-bottom: 0.5rem; }
            .step-desc { font-size: 0.82rem; color: var(--gray-600); line-height: 1.6; }

            /* ── TRUST ── */
            .trust { background: var(--blue-950); }
            .trust .section-title { color: white; }
            .trust .section-sub { color: rgba(219,234,254,0.65); }
            .trust .section-tag { color: var(--blue-300); }
            .trust-grid {
                display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem;
                margin-top: 3rem;
            }
            .trust-card {
                padding: 1.75rem;
                background: rgba(255,255,255,0.05);
                border: 1px solid rgba(147,197,253,0.12);
                border-radius: 16px; text-align: center;
                transition: all 0.3s;
            }
            .trust-card:hover { background: rgba(255,255,255,0.08); border-color: rgba(147,197,253,0.25); }
            .trust-icon {
                width: 52px; height: 52px; border-radius: 14px;
                background: rgba(37,99,235,0.3);
                display: flex; align-items: center; justify-content: center;
                margin: 0 auto 1rem;
            }
            .trust-icon svg { width: 24px; height: 24px; stroke: var(--blue-300); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
            .trust-title { font-size: 0.95rem; font-weight: 700; color: white; margin-bottom: 0.4rem; }
            .trust-desc { font-size: 0.78rem; color: rgba(219,234,254,0.55); line-height: 1.6; }

            /* ── FOOTER ── */
            footer {
                background: var(--blue-950);
                border-top: 1px solid rgba(147,197,253,0.1);
                padding: 2rem 4rem;
                display: flex; align-items: center; justify-content: space-between;
                flex-wrap: wrap; gap: 1rem;
            }
            footer .logo { font-size: 1.1rem; font-weight: 800; color: white; text-decoration: none; }
            footer .footer-links { display: flex; gap: 2rem; }
            footer .footer-links a { font-size: 0.8rem; color: rgba(219,234,254,0.5); text-decoration: none; transition: color 0.2s; }
            footer .footer-links a:hover { color: white; }
            footer .copy { font-size: 0.78rem; color: rgba(219,234,254,0.35); }

            /* ── ANIMATIONS ── */
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(24px); }
                to   { opacity: 1; transform: translateY(0); }
            }

            @media (max-width: 1024px) {
                nav { padding: 1rem 2rem; }
                .nav-links { display: none; }
                .hero { padding: 6rem 2rem 4rem; }
                .hero-content { grid-template-columns: 1fr; }
                .hero-visual { display: none; }
                section { padding: 4rem 2rem; }
                .search-section { padding: 0 2rem; }
                .search-fields { grid-template-columns: 1fr 1fr; }
                .fleet-grid { grid-template-columns: 1fr 1fr; }
                .steps-grid { grid-template-columns: 1fr 1fr; }
                .trust-grid { grid-template-columns: 1fr 1fr; }
                footer { padding: 1.5rem 2rem; }
            }
            @media (max-width: 600px) {
                .fleet-grid, .steps-grid, .trust-grid { grid-template-columns: 1fr; }
                .search-fields { grid-template-columns: 1fr; }
                .hero-stats { gap: 1.5rem; }
            }
        </style>
    </head>
    <body>

        <!-- NAV -->
        <nav id="navbar">
            <a href="#" class="nav-logo">
                <div class="nav-logo-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 11L6.5 6.5H17.5L19 11M17.5 16C16.67 16 16 15.33 16 14.5S16.67 13 17.5 13 19 13.67 19 14.5 18.33 16 17.5 16M6.5 16C5.67 16 5 15.33 5 14.5S5.67 13 6.5 13 8 13.67 8 14.5 7.33 16 6.5 16M19 6.5H5L3 11V17H5V18C5 18.55 5.45 19 6 19S7 18.55 7 18V17H17V18C17 18.55 17.45 19 18 19S19 18.55 19 18V17H21V11L19 6.5Z"/>
                    </svg>
                </div>
                RentCar
            </a>
            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Daftar Gratis</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <!-- HERO -->
        <section class="hero">
            <div class="hero-grid"></div>
            <div class="hero-content">
                <div>
            
                    <h1>Sewa Mobil <em>Nyaman</em> untuk Setiap Perjalanan</h1>
                    <p class="hero-desc">Pilihan armada lengkap, harga transparan, dan layanan 24/7. Perjalanan Anda dimulai di sini — mudah, cepat, dan terjangkau.</p>
                    <div class="hero-cta">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-hero">Mulai Sewa Sekarang</a>
                        @endif
                    </div>
                </div>

              
        </section>
        
        <section class="how" id="how">
            <div class="section-inner">
                <div style="text-align:center; max-width:560px; margin:0 auto 0.5rem;">
                    <div class="section-tag">Cara Kerja</div>
                    <div class="section-title">Sewa Mobil dalam <em>4 Langkah</em> Mudah</div>
                    <div class="section-sub" style="margin:0 auto;">Proses cepat dan transparan, tanpa biaya tersembunyi, langsung dari genggaman Anda.</div>
                </div>
                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-num">01</div>
                        <div class="step-title">Pilih Mobil</div>
                        <div class="step-desc">Telusuri koleksi armada kami dan pilih kendaraan yang sesuai kebutuhan dan budget Anda.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-num">02</div>
                        <div class="step-title">Tentukan Jadwal</div>
                        <div class="step-desc">Pilih tanggal mulai dan selesai sewa. Kami tersedia setiap hari, termasuk hari libur.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-num">03</div>
                        <div class="step-title">Konfirmasi & Bayar</div>
                        <div class="step-desc">Lakukan pembayaran melalui berbagai metode — transfer bank, kartu kredit, atau e-wallet.</div>
                    </div>
                    <div class="step-card">
                        <div class="step-num">04</div>
                        <div class="step-title">Nikmati Perjalanan</div>
                        <div class="step-desc">Mobil siap diantar ke lokasi Anda atau bisa diambil langsung di kantor kami. Selamat jalan!</div>
                    </div>
                </div>
            </div>
        </section>

          
        <script>
            // Nav scroll effect
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                navbar.classList.toggle('scrolled', window.scrollY > 20);
            });

            // Fleet filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                });
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(a => {
                a.addEventListener('click', e => {
                    const target = document.querySelector(a.getAttribute('href'));
                    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
                });
            });
        </script>
    </body>
</html>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AeroBlack - Drone Store')</title>
    <meta name="theme-color" content="#050505">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <meta name="description" content="AeroBlack — Koleksi drone monokrom minimalis untuk sinematografi, inspeksi, dan pemetaan dengan dukungan purna jual.">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'AeroBlack - Drone Store')">
    <meta property="og:description" content="Koleksi drone monokrom minimalis yang andal dan profesional.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og-default.svg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'AeroBlack - Drone Store')">
    <meta name="twitter:description" content="Koleksi drone monokrom minimalis yang andal dan profesional.">
    <meta name="twitter:image" content="{{ asset('og-default.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --bg:#050505; --surface:#0e0e0e; --ink:#f5f5f5; --muted:rgba(255,255,255,.72); --line:rgba(255,255,255,.08); }
        *,*::before,*::after{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system}
        a{color:inherit;text-decoration:none}
        .glass{background:linear-gradient(135deg,rgba(10,10,10,.92),rgba(18,18,18,.82));backdrop-filter:blur(16px);border-bottom:1px solid var(--line)}
        .gradient-bg{background:
            radial-gradient(1200px 80% at 80% -20%, rgba(255,255,255,.06), transparent 60%),
            linear-gradient(180deg,#0a0a0a,#050505);
        }
        .nav-link{position:relative;display:inline-flex;align-items:center;color:var(--muted);padding:.25rem 0;transition:.25s}
        .nav-link>span{padding:.4rem .8rem;border-radius:9999px;transition:background-color .2s,color .2s}
        .nav-link::after{content:'';position:absolute;left:0;right:0;bottom:-.4rem;height:2px;background:linear-gradient(90deg,transparent,#fff,transparent);opacity:0;transform:scaleX(.5);transition:.3s}
        .nav-link:hover{color:var(--ink)}
        .nav-link:hover>span{background:transparent;transform:none;box-shadow:none}
        .nav-link:hover::after{opacity:.6;transform:scaleX(1)}
        .nav-link:focus-visible>span{outline:2px solid rgba(255,255,255,.35);outline-offset:2px}
        .btn{display:inline-flex;align-items:center;justify-content:center;padding:.85rem 2.25rem;border-radius:9999px;font-weight:600;gap:.5rem;transition:.2s}
        .btn-primary{background:linear-gradient(135deg,#fff,#d4d4d4);color:#0f0f0f;box-shadow:0 16px 34px rgba(255,255,255,.2)}
        .btn-primary:hover{transform:none;box-shadow:0 10px 24px rgba(255,255,255,.16)}
        .btn-ghost{border:1px solid rgba(255,255,255,.22);color:#fff}
        .btn-ghost:hover{transform:none;background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.28)}
        .btn:focus-visible{outline:2px solid rgba(255,255,255,.35);outline-offset:2px}
        .card{background:linear-gradient(145deg,rgba(20,20,20,.92),rgba(8,8,8,.92));border:1px solid var(--line);border-radius:1.25rem;transition:border-color .25s, box-shadow .25s;overflow:hidden}
        .card:hover{transform:none;border-color:rgba(255,255,255,.18);box-shadow:none}
        .badge{border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.06);border-radius:9999px;padding:.25rem .6rem;font-size:.75rem}
        .container{max-width:80rem;margin-inline:auto;padding-inline:1.25rem}
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        /* Product detail two-column layout */
        .pd-grid{display:grid;gap:2rem}
        @media (min-width:640px){ /* sm */
          .pd-grid{grid-template-columns:minmax(0,1fr) 320px}
          .pd-aside{position:sticky;top:7rem}
        }
        @media (min-width:768px){ /* md */
          .pd-grid{grid-template-columns:minmax(0,1fr) 340px}
        }
        @media (min-width:1024px){ /* lg */
          .pd-grid{grid-template-columns:minmax(0,1fr) 380px}
        }
        .skip-link{position:absolute;left:-9999px;top:0;background:#fff;color:#000;padding:.5rem .75rem;border-radius:.5rem;box-shadow:0 6px 16px rgba(0,0,0,.25);z-index:60}
        .skip-link:focus{left:1rem;top:1rem}
        /* Footer link hover */
        .footer-link{position:relative;display:inline-flex;align-items:center;color:#cfcfcf;transition:color .25s}
        .footer-link::after{content:'';position:absolute;left:0;right:0;bottom:-.2rem;height:1px;background:linear-gradient(90deg,transparent,#fff,transparent);opacity:.7;transform:scaleX(0);transform-origin:left;transition:transform .25s}
        .footer-link:hover{color:#fff;transform:none}
        .footer-link:hover::after{transform:scaleX(1)}
        .footer-link:focus-visible{outline:2px solid rgba(255,255,255,.35);outline-offset:2px}
        input,textarea,select{background:rgba(0,0,0,.4);border:1px solid rgba(255,255,255,.15);border-radius:.75rem;padding:.75rem 1rem;color:#fff}
        input:focus-visible,textarea:focus-visible,select:focus-visible{outline:2px solid rgba(255,255,255,.35);outline-offset:2px}
        @media (prefers-reduced-motion: reduce){ *{animation-duration:.001ms !important;animation-iteration-count:1 !important;transition-duration:.001ms !important;scroll-behavior:auto !important} }
        @media (max-width:640px){ h1{font-size:clamp(1.75rem,4vw+1rem,2.5rem)} h2{font-size:clamp(1.25rem,2.5vw+1rem,1.75rem)} }
    </style>
    @stack('head')
</head>
<body>
    <a href="#content" class="skip-link">Lewati ke konten</a>
    <header class="glass fixed top-0 inset-x-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-semibold tracking-wide">
                <span class="sr-only">Home</span>
                <img src="{{ asset('favicon.svg') }}" alt="AeroBlack" class="w-6 h-6">
                <span>AeroBlack</span>
            </a>
            <nav class="hidden md:flex items-center gap-4">
                <a href="{{ route('home') }}" class="nav-link @if(request()->routeIs('home')) text-white @endif" @if(request()->routeIs('home')) aria-current="page" @endif><span>Beranda</span></a>
                <a href="{{ route('products') }}" class="nav-link @if(request()->routeIs('products')) text-white @endif" @if(request()->routeIs('products')) aria-current="page" @endif><span>Produk</span></a>
                <a href="{{ route('services') }}" class="nav-link @if(request()->routeIs('services')) text-white @endif" @if(request()->routeIs('services')) aria-current="page" @endif><span>Layanan</span></a>
                <a href="{{ route('about') }}" class="nav-link @if(request()->routeIs('about')) text-white @endif" @if(request()->routeIs('about')) aria-current="page" @endif><span>Tentang</span></a>
                <a href="{{ route('contact') }}" class="nav-link @if(request()->routeIs('contact')) text-white @endif" @if(request()->routeIs('contact')) aria-current="page" @endif><span>Kontak</span></a>
                <a href="{{ route('cart') }}" class="nav-link" aria-label="Keranjang"><span>Cart <span id="cart-count" class="ml-1 text-xs bg-white/10 rounded-full px-2 py-0.5">0</span></span></a>
            </nav>
            <button id="mobile-toggle" class="md:hidden text-white/80" aria-label="Toggle menu" aria-expanded="false">Menu</button>
        </div>
        <div id="mobile-menu" class="hidden md:hidden px-6 pb-4 space-y-2">
            <a class="block nav-link" href="{{ route('home') }}"><span>Beranda</span></a>
            <a class="block nav-link" href="{{ route('products') }}"><span>Produk</span></a>
            <a class="block nav-link" href="{{ route('services') }}"><span>Layanan</span></a>
            <a class="block nav-link" href="{{ route('about') }}"><span>Tentang</span></a>
            <a class="block nav-link" href="{{ route('contact') }}"><span>Kontak</span></a>
            <a class="block nav-link" href="{{ route('cart') }}"><span>Cart <span id="cart-count-mobile" class="ml-1 text-xs bg-white/10 rounded-full px-2">0</span></span></a>
        </div>
    </header>

    <main id="content" class="pt-20 min-h-screen">
        @yield('content')
    </main>

    <footer class="border-t border-white/10 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-4 gap-8 text-sm text-white/70">
            <div>
                <div class="text-lg font-semibold mb-3">AeroBlack</div>
                <p>Koleksi drone monokrom berkualitas untuk aerial imaging dan industri.</p>
            </div>
            <div>
                <div class="font-medium mb-3">Navigasi</div>
                <ul class="space-y-2">
                    <li><a class="footer-link" href="{{ route('products') }}">Produk</a></li>
                    <li><a class="footer-link" href="{{ route('services') }}">Layanan</a></li>
                    <li><a class="footer-link" href="{{ route('about') }}">Tentang</a></li>
                    <li><a class="footer-link" href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div>
                <div class="font-medium mb-3">Layanan</div>
                <ul class="space-y-2">
                    <li>After-sales support</li>
                    <li>Maintenance & perbaikan</li>
                    <li>Pelatihan operator</li>
                    <li>Kustom integrasi payload</li>
                </ul>
            </div>
            <div>
                <div class="font-medium mb-3">Kontak</div>
                <ul class="space-y-2">
                    <li>hello@aeroblack.id</li>
                    <li>+62 21 1234 5678</li>
                    <li>Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 text-center py-6 text-white/50 text-xs">&copy; {{ now()->year }} AeroBlack. All rights reserved.</div>
        <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-white/50 gap-3">
            <div>Partner bersertifikat • Proses QC internal • Dukungan teknis 24/7</div>
            <div class="flex items-center gap-4">
                <a href="#" class="footer-link">Kebijakan Privasi</a>
                <a href="#" class="footer-link">Syarat & Ketentuan</a>
                <a href="#" class="footer-link">Status Layanan</a>
            </div>
        </div>
    </footer>

    <script>
    (function(){
      const toggle = document.getElementById('mobile-toggle');
      const menu = document.getElementById('mobile-menu');
      if (toggle && menu) toggle.addEventListener('click', ()=> { const isHidden = menu.classList.toggle('hidden'); toggle.setAttribute('aria-expanded', String(!isHidden)); });

      const KEY = 'aeroblack_cart_v1';
      function readCart(){ try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch { return []; } }
      function writeCart(items){ localStorage.setItem(KEY, JSON.stringify(items)); updateBadge(items); }
      function updateBadge(items){ const count = items.reduce((n,i)=> n + (i.qty||1), 0); const els=[document.getElementById('cart-count'),document.getElementById('cart-count-mobile')]; els.forEach(el=>{ if(el) el.textContent=String(count); }); }
      function addToCart(item){ const cart=readCart(); const idx=cart.findIndex(x=> x.slug===item.slug); if(idx>=0) cart[idx].qty=(cart[idx].qty||1)+(item.qty||1); else cart.push({...item, qty:item.qty||1}); writeCart(cart); toast('Ditambahkan ke keranjang'); }
      function removeFromCart(slug){ const cart=readCart().filter(x=> x.slug!==slug); writeCart(cart); }
      function clearCart(){ writeCart([]); }
      function toast(msg){ const t=document.createElement('div'); t.setAttribute('role','status'); t.setAttribute('aria-live','polite'); t.className='fixed top-6 right-6 bg-white text-black px-4 py-2 rounded-lg shadow-lg z-50'; t.textContent=msg; document.body.appendChild(t); setTimeout(()=>t.remove(),2000); }
      window.toast = toast;
      window.AeroCart = { readCart, writeCart, addToCart, removeFromCart, clearCart };
      updateBadge(readCart());
    })();
    </script>
    @stack('scripts')
</body>
</html>



@extends('layouts.drone')

@section('title','AeroBlack — Drone Monochrome Store')

@section('content')
    <section class="gradient-bg">
        <div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl md:text-6xl font-bold leading-tight">
                    Koleksi Drone Monokrom
                    <span class="block text-white/60">Minimalis. Presisi. Siap Terbang.</span>
                </h1>
                <p class="mt-6 text-lg text-white/70 max-w-xl">Temukan lineup drone hitam-putih kami untuk kebutuhan aerial imaging, inspeksi industri, hingga sinematografi. Desain modern, performa andal.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('products') }}" class="btn btn-primary">Lihat Produk</a>
                    <a href="{{ route('services') }}" class="btn btn-ghost">Layanan & Dukungan</a>
                </div>
                <div class="mt-10 flex items-center gap-4 text-sm text-white/60">
                    <span class="badge">Garansi 24 Bulan</span>
                    <span class="badge">Suku Cadang Lokal</span>
                    <span class="badge">Dukungan 24/7</span>
                </div>
            </div>
            <div>
                <div class="card p-6">
                    <div class="aspect-[16/10] w-full bg-neutral-900 border border-white/10 rounded-xl flex items-center justify-center">
                        <svg viewBox="0 0 480 220" class="w-5/6" fill="none" stroke="#fff" stroke-opacity="0.85" stroke-width="3" aria-label="Ilustrasi drone">
                            <rect x="160" y="95" width="160" height="30" rx="8"/>
                            <circle cx="110" cy="110" r="35"/>
                            <circle cx="370" cy="110" r="35"/>
                            <line x1="60" y1="110" x2="30" y2="110"/>
                            <line x1="420" y1="110" x2="450" y2="110"/>
                            <rect x="230" y="70" width="20" height="50" rx="4"/>
                            <rect x="240" y="70" width="20" height="50" rx="4"/>
                        </svg>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center text-xs text-white/60">
                        <div class="card p-3"><div>4K Video</div></div>
                        <div class="card p-3"><div>45m Flight</div></div>
                        <div class="card p-3"><div>Wind-Resist</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-end justify-between mb-6">
                <h2 class="text-2xl font-semibold">Produk Unggulan</h2>
                <a class="text-sm text-white/70 hover:text-white" href="{{ route('products') }}">Lihat semua &rarr;</a>
            </div>
            <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(240px,1fr))]">
                @forelse ($products ?? [] as $p)
                <div class="card group h-full flex flex-col">
                    <a href="{{ route('product.detail', $p['slug']) }}" class="block">
                        <div class="aspect-[4/3] bg-neutral-900 border-b border-white/10 flex items-center justify-center">
                            <div class="w-4/5 h-2/3 border border-white/15 rounded-xl"></div>
                        </div>
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">{{ $p['name'] }}</h3>
                            <span class="text-xs text-white/60">BW</span>
                        </div>
                        <p class="mt-2 text-sm text-white/60">{{ $p['summary'] }}</p>
                        <div class="mt-auto pt-4 flex items-center justify-between text-sm">
                            <span class="text-white">Rp {{ number_format($p['price'],0,',','.') }}</span>
                            <button class="btn btn-ghost text-xs" onclick="AeroCart.addToCart({slug:'{{ $p['slug'] }}', name:'{{ $p['name'] }}', price:{{ $p['price'] }}})">Tambah</button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full">
                    <div class="card p-8 text-center">
                        <div class="font-medium">Belum ada produk unggulan</div>
                        <p class="mt-2 text-white/70">Kembali lagi nanti atau cek halaman produk untuk daftar lengkap.</p>
                        <div class="mt-6">
                            <a class="btn btn-primary" href="{{ route('products') }}">Ke Halaman Produk</a>
                        </div>
                    </div>
                </div>
                @endforelse
                <div class="card p-6 flex flex-col justify-between">
                    <div>
                        <div class="text-sm text-white/60">Butuh Rekomendasi?</div>
                        <p class="mt-2 text-white/80">Konsultasi singkat agar Anda dapat memilih drone yang tepat.</p>
                    </div>
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a class="btn btn-primary w-full" href="{{ route('services') }}">Konsultasi</a>
                        <a class="btn btn-ghost w-full" href="{{ route('contact') }}">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16">
        <div class="max-w-7xl mx-auto px-6 grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
            <div class="card p-6">
                <div class="text-sm text-white/60">Pengiriman</div>
                <div class="mt-2 text-lg">Gratis ongkir Jawa & Bali</div>
            </div>
            <div class="card p-6">
                <div class="text-sm text-white/60">Garansi</div>
                <div class="mt-2 text-lg">Perlindungan 24 bulan</div>
            </div>
            <div class="card p-6">
                <div class="text-sm text-white/60">Dukungan</div>
                <div class="mt-2 text-lg">Tim teknis 24/7</div>
            </div>
        </div>
    </section>

    <section class="mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-semibold mb-6">Mengapa Memilih AeroBlack?</h2>
            <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
                <div class="card p-6">
                    <div class="text-sm text-white/60">Kualitas Kamera</div>
                    <p class="mt-2 text-white/80">Rekaman tajam hingga 5.1K, profil warna profesional, dan gimbal 3-axis yang stabil.</p>
                </div>
                <div class="card p-6">
                    <div class="text-sm text-white/60">Reliabilitas Terbang</div>
                    <p class="mt-2 text-white/80">Waktu terbang panjang, tahan angin, serta sistem navigasi multi-GNSS yang akurat.</p>
                </div>
                <div class="card p-6">
                    <div class="text-sm text-white/60">Layanan Purna Jual</div>
                    <p class="mt-2 text-white/80">Garansi 24 bulan, suku cadang tersedia, dan dukungan teknis langsung dari tim kami.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-semibold mb-6">Use Cases</h2>
            <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
                <div class="card p-6">
                    <div class="text-sm text-white/60">Inspeksi Industri</div>
                    <p class="mt-2 text-white/80">Inspeksi area sulit dijangkau dengan akurasi tinggi untuk utilitas, minyak & gas, serta konstruksi.</p>
                </div>
                <div class="card p-6">
                    <div class="text-sm text-white/60">Sinematografi</div>
                    <p class="mt-2 text-white/80">Gerak halus, profiling warna profesional, dan dukungan ND filter untuk produksi kelas studio.</p>
                </div>
                <div class="card p-6">
                    <div class="text-sm text-white/60">Pemetaan & Survey</div>
                    <p class="mt-2 text-white/80">Misi otomatis, titik kontrol, dan integrasi RTK/LiDAR untuk data spasial presisi.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-semibold mb-6">Testimoni</h2>
            <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
                <div class="card p-6">
                    <p class="text-white/80">"Stabil, tajam, dan dukungan teknisnya cepat. Sangat membantu proyek inspeksi kami."</p>
                    <div class="mt-3 text-sm text-white/60">- Raka, Engineer Utilitas</div>
                </div>
                <div class="card p-6">
                    <p class="text-white/80">"Profil warna flat memudahkan color grading. Hasilnya konsisten dan profesional."</p>
                    <div class="mt-3 text-sm text-white/60">- Mira, Sinematografer</div>
                </div>
                <div class="card p-6">
                    <p class="text-white/80">"Pengiriman cepat, garansi jelas, dan suku cadang ada. Sangat direkomendasikan."</p>
                    <div class="mt-3 text-sm text-white/60">- Anton, Kontraktor</div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16 mb-8">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-semibold mb-6">FAQ</h2>
            <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
                <div class="card p-6">
                    <div class="font-medium">Apakah ada pelatihan untuk operator baru?</div>
                    <p class="mt-2 text-white/70">Ya. Kami menyediakan kurikulum dari dasar hingga lanjutan, mencakup regulasi dan best practice.</p>
                </div>
                <div class="card p-6">
                    <div class="font-medium">Bagaimana layanan purna jualnya?</div>
                    <p class="mt-2 text-white/70">Garansi 24 bulan, perbaikan di workshop kami, serta ketersediaan suku cadang resmi.</p>
                </div>
                <div class="card p-6">
                    <div class="font-medium">Apakah tersedia integrasi payload kustom?</div>
                    <p class="mt-2 text-white/70">Tersedia. Tim kami dapat membantu integrasi thermal, LiDAR, atau sensor lain sesuai kebutuhan.</p>
                </div>
                <div class="card p-6">
                    <div class="font-medium">Area pengiriman?</div>
                    <p class="mt-2 text-white/70">Seluruh Indonesia. Gratis ongkir untuk wilayah tertentu dengan ketentuan berlaku.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

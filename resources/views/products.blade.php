@extends('layouts.drone')
@section('title','AeroBlack — Produk')
@section('content')
<section>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-3xl font-semibold">Semua Produk</h1>
        <p class="mt-2 text-white/70 max-w-3xl">Pilih drone monokrom sesuai kebutuhan Anda: sinematografi, inspeksi industri, hingga pemetaan. Semua unit melewati proses QC dan siap digunakan dengan dukungan purna jual.</p>
        <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(240px,1fr))]">
            @forelse (($products ?? []) as $p)
            <div class="card h-full flex flex-col">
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
                    <div class="text-lg font-medium">Belum ada produk</div>
                    <p class="mt-2 text-white/70">Produk akan segera hadir. Sementara itu, lihat layanan kami atau hubungi tim untuk konsultasi.</p>
                    <div class="mt-6 flex items-center justify-center gap-3">
                        <a href="{{ route('services') }}" class="btn btn-ghost">Layanan</a>
                        <a href="{{ route('contact') }}" class="btn btn-primary">Kontak</a>
                    </div>
                </div>
            </div>
            @endforelse
            <div class="card p-6 flex flex-col justify-between">
                <div>
                    <div class="text-sm text-white/60">Butuh bantuan memilih?</div>
                    <p class="mt-2 text-white/80">Konsultasi gratis untuk rekomendasi unit sesuai kebutuhan.</p>
                </div>
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('services') }}" class="btn btn-primary w-full">Konsultasi</a>
                    <a href="{{ route('contact') }}" class="btn btn-ghost w-full">Hubungi</a>
                </div>
            </div>
        </div>
        <div class="mt-12 grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
            <div class="card p-6">
                <div class="text-sm text-white/60">Panduan Pemilihan</div>
                <p class="mt-2 text-white/80">Untuk durasi terbang maksimal, pilih seri DR-05 ke atas. Untuk produksi film, seri Cine dengan profil flat lebih ideal.</p>
            </div>
            <div class="card p-6">
                <div class="text-sm text-white/60">Garansi & Layanan</div>
                <p class="mt-2 text-white/80">Garansi resmi 24 bulan, layanan servis cepat, dan ketersediaan suku cadang.</p>
            </div>
            <div class="card p-6">
                <div class="text-sm text-white/60">Pengiriman</div>
                <p class="mt-2 text-white/80">Pengiriman seluruh Indonesia. Gratis ongkir wilayah tertentu dengan ketentuan berlaku.</p>
            </div>
        </div>
    </div>
</section>

<section class="mt-10 mb-8">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-2xl font-semibold mb-4">FAQ</h2>
        <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
            <div class="card p-6"><div class="font-medium">Apakah ada uji terbang sebelum dikirim?</div><p class="mt-2 text-white/70">Ya, setiap unit diuji fungsi dasar, konektivitas, dan stabilisasi sebelum pengiriman.</p></div>
            <div class="card p-6"><div class="font-medium">Apakah tersedia demo?</div><p class="mt-2 text-white/70">Hubungi tim kami untuk jadwal demo atau konsultasi kebutuhan proyek Anda.</p></div>
        </div>
    </div>
</section>
@endsection

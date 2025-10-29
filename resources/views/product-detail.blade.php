@extends('layouts.drone')
@section('title','AeroBlack — Detail Produk')
@section('content')
<section>
  <div class="max-w-6xl mx-auto px-6 py-10 pd-grid">
    <div>
      <div class="card p-6">
      <div class="aspect-[4/3] bg-neutral-900 border border-white/10 rounded-xl flex items-center justify-center">
        <div class="w-5/6 h-5/6 border border-white/15 rounded-xl"></div>
      </div>
      <div class="mt-4 grid grid-cols-3 gap-3 text-center text-xs text-white/60">
        @foreach (($product['badges'] ?? []) as $b)
        <div class="card p-3"><div>{{ $b }}</div></div>
        @endforeach
      </div>
      <div class="mt-10 grid gap-4 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
        <div class="card p-5">
          <div class="text-sm text-white/60">Paket</div>
          <ul class="mt-2 list-disc list-inside text-white/80 text-sm">
            <li>Unit drone & baterai</li>
            <li>Remote & kabel</li>
            <li>Propeller cadangan</li>
          </ul>
        </div>
        <div class="card p-5">
          <div class="text-sm text-white/60">Kelengkapan</div>
          <ul class="mt-2 list-disc list-inside text-white/80 text-sm">
            <li>Garansi resmi 24 bulan</li>
            <li>Panduan cepat</li>
            <li>Akses dukungan 24/7</li>
          </ul>
        </div>
      </div>

      <div class="mt-6 grid gap-4 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
        <div class="card p-5">
          <div class="text-sm text-white/60">Spesifikasi Teknis</div>
          <ul class="mt-2 list-disc list-inside text-white/80 text-sm">
            <li>Sensor: 1&quot;/1.3&quot; (model tergantung seri)</li>
            <li>Video: hingga 5.1K atau 4K60</li>
            <li>Stabilisasi: Gimbal 3-axis</li>
            <li>Navigasi: GPS + GLONASS</li>
            <li>Waktu terbang: hingga 45 menit</li>
          </ul>
        </div>
        <div class="card p-5">
          <div class="text-sm text-white/60">Pengiriman & Garansi</div>
          <ul class="mt-2 list-disc list-inside text-white/80 text-sm">
            <li>Pengiriman seluruh Indonesia</li>
            <li>Gratis ongkir area tertentu</li>
            <li>Garansi 24 bulan & layanan servis cepat</li>
          </ul>
        </div>
      </div>

      <div class="mt-10">
        <h2 class="text-xl font-semibold mb-4">FAQ Produk</h2>
        <div class="grid gap-4 grid-cols-[repeat(auto-fill,minmax(300px,1fr))]">
          <div class="card p-5">
            <div class="font-medium">Apakah kompatibel dengan ND filter?</div>
            <p class="mt-2 text-white/70">Ya, seri Cine mendukung penggunaan ND filter standar.</p>
          </div>
          <div class="card p-5">
            <div class="font-medium">Apakah tersedia mode otomatis untuk pemetaan?</div>
            <p class="mt-2 text-white/70">Untuk seri enterprise, misi otomatis dan waypoints tersedia.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="pd-aside w-full">
      <div class="card p-6">
        <h1 class="text-2xl font-semibold">{{ $product['name'] }}</h1>
        <p class="mt-3 text-white/70">{{ $product['summary'] }}</p>
        <div class="mt-6 text-2xl">Rp {{ number_format($product['price'],0,',','.') }}</div>
        <div class="mt-6 flex flex-col sm:flex-row gap-3">
          <button class="btn btn-primary" onclick="AeroCart.addToCart({slug:'{{ $product['slug'] }}', name:'{{ $product['name'] }}', price:{{ $product['price'] }}}); window.location.href='{{ route('checkout') }}'">Beli Sekarang</button>
          <button class="btn btn-ghost" onclick="AeroCart.addToCart({slug:'{{ $product['slug'] }}', name:'{{ $product['name'] }}', price:{{ $product['price'] }}})">Tambah ke Keranjang</button>
        </div>
        <ul class="mt-6 text-sm text-white/70 space-y-1">
          <li>Garansi 24 bulan</li>
          <li>Pengiriman cepat</li>
          <li>Dukungan teknis 24/7</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="max-w-6xl mx-auto px-6 mt-16">
    <div class="flex items-end justify-between mb-6">
      <h2 class="text-2xl font-semibold">Produk Lainnya</h2>
      <a class="text-sm text-white/70 hover:text-white" href="{{ route('products') }}">Lihat semua →</a>
    </div>
    @if(!empty($related ?? []))
      <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(240px,1fr))]">
        @foreach ($related as $p)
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
        @endforeach
      </div>
    @else
      <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(240px,1fr))]">
        <a href="{{ route('products') }}" class="card p-6 flex items-center justify-center text-center">
          <div>
            <div class="text-lg font-medium">Lihat Koleksi Lengkap</div>
            <p class="mt-2 text-white/70">Jelajahi semua model dan varian.</p>
            <div class="mt-4"><span class="btn btn-primary">Semua Produk</span></div>
          </div>
        </a>
        <div class="card">
          <div class="aspect-[4/3] bg-neutral-900 border-b border-white/10"></div>
          <div class="p-5">
            <div class="h-4 bg-white/10 rounded w-2/3"></div>
            <div class="mt-2 h-3 bg-white/10 rounded w-3/4"></div>
          </div>
        </div>
        <div class="card">
          <div class="aspect-[4/3] bg-neutral-900 border-b border-white/10"></div>
          <div class="p-5">
            <div class="h-4 bg-white/10 rounded w-2/3"></div>
            <div class="mt-2 h-3 bg-white/10 rounded w-3/4"></div>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection

@extends('layouts.drone')
@section('title','Halaman Tidak Ditemukan — AeroBlack')
@section('content')
<section>
  <div class="max-w-3xl mx-auto px-6 py-24 text-center">
    <div class="text-6xl font-bold">404</div>
    <p class="mt-4 text-white/70">Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
    <div class="mt-8 flex items-center justify-center gap-3">
      <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
      <a href="{{ route('products') }}" class="btn btn-ghost">Lihat Produk</a>
    </div>
  </div>
  <div class="max-w-5xl mx-auto px-6 grid md:grid-cols-3 gap-6">
    <div class="card p-6"><div class="text-sm text-white/60">Tips</div><p class="mt-2 text-white/80">Periksa kembali URL atau gunakan navigasi di atas.</p></div>
    <div class="card p-6"><div class="text-sm text-white/60">Bantuan</div><p class="mt-2 text-white/80">Butuh bantuan? Kunjungi halaman Kontak kami.</p></div>
    <div class="card p-6"><div class="text-sm text-white/60">Produk</div><p class="mt-2 text-white/80">Jelajahi koleksi drone monokrom kami.</p></div>
  </div>
</section>
@endsection


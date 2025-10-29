@extends('layouts.drone')
@section('title','AeroBlack — Tentang')
@section('content')
<section>
  <div class="max-w-7xl mx-auto px-6 py-14">
    <h1 class="text-3xl font-semibold mb-4">Tentang AeroBlack</h1>
    <p class="text-white/70">Kami menghadirkan koleksi drone monokrom yang mengutamakan fungsionalitas dan estetika minimalis. Fokus kami pada kualitas kamera, stabilitas terbang, dan reliabilitas sistem menjadikan setiap unit siap dipakai di lapangan.</p>
    <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))] mt-10 items-stretch">
      <div class="card p-6 h-full">
        <div class="text-sm text-white/60">Misi</div>
        <div class="mt-2">Menyediakan solusi udara presisi dalam balutan desain hitam putih.</div>
      </div>
      <div class="card p-6 h-full">
        <div class="text-sm text-white/60">Nilai</div>
        <div class="mt-2">Sederhana, andal, dapat ditingkatkan.</div>
      </div>
      <div class="card p-6 h-full">
        <div class="text-sm text-white/60">Keahlian</div>
        <div class="mt-2">Aerial imaging, inspeksi industri, sinematografi.</div>
      </div>
    </div>
  </div>
</section>
<section class="mt-12">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-2xl font-semibold mb-4">Tonggak Perjalanan</h2>
    <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))] items-stretch">
      <div class="card p-6 h-full"><div class="text-sm text-white/60">2019</div><div class="mt-2">Rilis seri DR pertama untuk sinematografi.</div></div>
      <div class="card p-6 h-full"><div class="text-sm text-white/60">2021</div><div class="mt-2">Ekspansi ke lini enterprise & inspeksi industri.</div></div>
      <div class="card p-6 h-full"><div class="text-sm text-white/60">2024</div><div class="mt-2">Integrasi RTK/LiDAR dan dukungan layanan 24/7.</div></div>
    </div>
  </div>
</section>
@endsection

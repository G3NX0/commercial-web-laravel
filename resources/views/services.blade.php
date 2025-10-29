@extends('layouts.drone')
@section('title','AeroBlack — Layanan')
@section('content')
<section>
  <div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-semibold mb-2">Layanan & Dukungan</h1>
    <p class="text-white/70 max-w-3xl mb-8">Kami membantu dari instalasi hingga operasional harian. Tim teknis berpengalaman siap mendukung kebutuhan Anda.</p>
    <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(280px,1fr))]">
      <div class="card p-6">
        <h3 class="text-xl font-semibold">After-Sales & Garansi</h3>
        <p class="mt-2 text-white/70">Penanganan klaim cepat, penggantian suku cadang asli, dan perpanjangan garansi.</p>
      </div>
      <div class="card p-6">
        <h3 class="text-xl font-semibold">Maintenance & Perbaikan</h3>
        <p class="mt-2 text-white/70">Jadwal servis berkala, kalibrasi sensor, serta perbaikan tingkat komponen.</p>
      </div>
      <div class="card p-6">
        <h3 class="text-xl font-semibold">Pelatihan Operator</h3>
        <p class="mt-2 text-white/70">Kurikulum penerbangan drone dari basic hingga advance, termasuk peraturan udara.</p>
      </div>
      <div class="card p-6">
        <h3 class="text-xl font-semibold">Integrasi & Kustom</h3>
        <p class="mt-2 text-white/70">Integrasi payload (thermal, LiDAR), workflow data, dan automasi misi.</p>
      </div>
    </div>
  </div></section>

<section class="mt-12">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
      <div class="card p-6">
        <div class="text-sm text-white/60">SLA</div>
        <p class="mt-2 text-white/80">Respon 4 jam kerja, estimasi perbaikan 2-5 hari tergantung tingkat kerusakan.</p>
      </div>
      <div class="card p-6">
        <div class="text-sm text-white/60">On-site Support</div>
        <p class="mt-2 text-white/80">Tersedia kunjungan teknisi di area tertentu untuk kebutuhan kritikal.</p>
      </div>
      <div class="card p-6">
        <div class="text-sm text-white/60">Dokumentasi</div>
        <p class="mt-2 text-white/80">Panduan, video tutorial, dan best practice untuk operasional harian.</p>
      </div>
    </div>
  </div>
</section>
@endsection


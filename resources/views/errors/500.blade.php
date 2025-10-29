@extends('layouts.drone')
@section('title','Kesalahan Server — AeroBlack')
@section('content')
<section>
  <div class="max-w-3xl mx-auto px-6 py-24 text-center">
    <div class="text-4xl font-semibold">Terjadi Kesalahan</div>
    <p class="mt-4 text-white/70">Server mengalami kendala. Tim kami sudah diberi tahu (jika diaktifkan) dan akan segera menanganinya.</p>
    <div class="mt-8 flex items-center justify-center gap-3">
      <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
      <a href="{{ route('contact') }}" class="btn btn-ghost">Hubungi Kami</a>
    </div>
  </div>
</section>
@endsection


@extends('layouts.drone')
@section('title','AeroBlack - Kontak')
@section('content')
<section>
  <div class="max-w-3xl mx-auto px-6 py-14">
    <h1 class="text-3xl font-semibold mb-2">Hubungi Kami</h1>
    <p class="text-white/70 mb-6">Kirim pesan, tim kami akan merespons secepatnya.</p>
    <form class="card p-6 space-y-5" onsubmit="event.preventDefault(); const n=document.getElementById('name').value; const t=document.createElement('div'); t.className='fixed top-6 right-6 bg-white text-black px-5 py-3 rounded-lg shadow-lg'; t.textContent='Terima kasih, '+(n||'Pengunjung')+'! Pesan terkirim.'; document.body.appendChild(t); setTimeout(()=>t.remove(),2500); event.target.reset();">
      <div>
        <label class="block text-sm mb-2" for="name">Nama</label>
        <input id="name" class="w-full bg-black/40 border border-white/15 rounded-lg px-4 py-3 focus:outline-none focus:ring focus:ring-white/20" required />
      </div>
      <div>
        <label class="block text-sm mb-2" for="email">Email</label>
        <input id="email" type="email" class="w-full bg-black/40 border border-white/15 rounded-lg px-4 py-3 focus:outline-none focus:ring focus:ring-white/20" required />
      </div>
      <div>
        <label class="block text-sm mb-2" for="message">Pesan</label>
        <textarea id="message" rows="5" class="w-full bg-black/40 border border-white/15 rounded-lg px-4 py-3 focus:outline-none focus:ring focus:ring-white/20" required></textarea>
      </div>
      <button class="btn btn-primary w-full sm:w-auto">Kirim Pesan</button>
    </form>
  </div>
</section>

  <section class="mt-12">
    <div class="max-w-7xl mx-auto px-6 grid gap-6 grid-cols-[repeat(auto-fill,minmax(260px,1fr))]">
    <div class="card p-6">
      <div class="text-sm text-white/60">Jam Operasional</div>
      <p class="mt-2 text-white/80">Senin–Jumat 09.00–18.00 WIB, Sabtu 09.00–15.00 WIB.</p>
    </div>
    <div class="card p-6">
      <div class="text-sm text-white/60">Alamat</div>
      <p class="mt-2 text-white/80">Jakarta, Indonesia. Kunjungan by appointment.</p>
    </div>
    <div class="card p-6">
      <div class="text-sm text-white/60">SLA Respons</div>
      <p class="mt-2 text-white/80">Email dibalas dalam 1x24 jam kerja. Urgent case hubungi nomor dukungan.</p>
    </div>
  </div>
</section>
@endsection

@extends('layouts.drone')
@section('title','AeroBlack - Checkout')
@section('content')
<a href="#main" class="skip-link">Lewati ke konten</a>
<section id="main" class="mt-2">
  <div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-semibold">Checkout</h1>
    <p class="mt-2 text-white/70 max-w-3xl">Lengkapi alamat pengiriman dan pilih kurir. Ringkasan pesanan ditampilkan di sebelah kanan.</p>

    <div class="mt-8 pd-grid">
      <div>
        <div id="empty-state" class="card p-8 hidden">
          <div class="text-lg font-medium">Keranjang Anda kosong</div>
          <p class="mt-2 text-white/70">Tambahkan produk ke keranjang terlebih dahulu sebelum checkout.</p>
          <div class="mt-6 flex gap-3">
            <a href="{{ route('products') }}" class="btn btn-primary">Lihat Produk</a>
            <a href="{{ route('cart') }}" class="btn btn-ghost">Lihat Keranjang</a>
          </div>
        </div>

        <form id="checkout-form" class="space-y-6" method="POST" action="{{ route('checkout.store') }}">
          @csrf
          <input type="hidden" name="items" id="items_json">
          <div class="card p-6">
            <div class="text-lg font-semibold">Informasi Kontak</div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
              <div>
                <label class="text-sm text-white/70" for="name">Nama Lengkap</label>
                <input id="name" name="name" type="text" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Nama Anda">
              </div>
              <div>
                <label class="text-sm text-white/70" for="phone">No. HP</label>
                <input id="phone" name="phone" type="tel" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="08xxxxxxxxxx">
              </div>
              <div class="sm:col-span-2">
                <label class="text-sm text-white/70" for="email">Email</label>
                <input id="email" name="email" type="email" class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="email@domain.com">
              </div>
            </div>
          </div>

          <div class="card p-6">
            <div class="text-lg font-semibold">Alamat Pengiriman</div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
              <div>
                <label class="text-sm text-white/70" for="province">Provinsi</label>
                <input id="province" name="province" type="text" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Contoh: DKI Jakarta">
              </div>
              <div>
                <label class="text-sm text-white/70" for="city">Kota/Kabupaten</label>
                <input id="city" name="city" type="text" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Contoh: Jakarta Selatan">
              </div>
              <div>
                <label class="text-sm text-white/70" for="district">Kecamatan</label>
                <input id="district" name="district" type="text" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Contoh: Kebayoran Baru">
              </div>
              <div>
                <label class="text-sm text-white/70" for="zip">Kode Pos</label>
                <input id="zip" name="zip" type="text" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Contoh: 12190">
              </div>
              <div class="sm:col-span-2">
                <label class="text-sm text-white/70" for="address">Alamat Lengkap</label>
                <textarea id="address" name="address" rows="3" required class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Nama jalan, nomor rumah, RT/RW, patokan"></textarea>
              </div>
              <div class="sm:col-span-2">
                <label class="text-sm text-white/70" for="note">Catatan (opsional)</label>
                <input id="note" name="note" type="text" class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2" placeholder="Contoh: Titip di security bila tidak di tempat">
              </div>
            </div>
          </div>

          <div class="card p-6">
            <div class="text-lg font-semibold">Pengiriman</div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
              <div>
                <label class="text-sm text-white/70" for="courier">Kurir</label>
                <select id="courier" name="courier" class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2">
                  <option value="jne">JNE</option>
                  <option value="jnt">J&T</option>
                  <option value="sicepat">SiCepat</option>
                </select>
              </div>
              <div>
                <label class="text-sm text-white/70" for="service">Layanan</label>
                <select id="service" name="service" class="mt-1 w-full bg-transparent border border-white/15 rounded-lg px-3 py-2">
                  <!-- Diisi dinamis oleh JS -->
                </select>
              </div>
              <div class="sm:col-span-2 text-white/70 text-sm" id="eta">Perkiraan tiba: -</div>
            </div>
          </div>

          <div class="card p-6">
            <div class="text-lg font-semibold">Metode Pembayaran</div>
            <div class="mt-3 grid gap-3">
              <label class="flex items-center gap-3"><input type="radio" name="payment" value="transfer" checked> <span>Transfer Bank</span></label>
              <label class="flex items-center gap-3"><input type="radio" name="payment" value="ewallet"> <span>E-Wallet (OVO/DANA/GoPay)</span></label>
              <label class="flex items-center gap-3"><input type="radio" name="payment" value="cod"> <span>Bayar di Tempat (COD)</span></label>
            </div>
          </div>
        </form>
      </div>

      <aside class="pd-aside w-full">
        <div class="card p-6">
          <div class="text-lg font-semibold">Ringkasan Pesanan</div>
          <div id="summary-list" class="mt-3 space-y-3"></div>
          <div class="mt-4 border-t border-white/10 pt-4 text-sm">
            <div class="flex items-center justify-between"><span>Subtotal</span><span id="sum-subtotal">Rp 0</span></div>
            <div class="flex items-center justify-between mt-2"><span>Ongkir</span><span id="sum-ship">Rp 0</span></div>
            <div class="flex items-center justify-between mt-2"><span>Diskon</span><span id="sum-disc">Rp 0</span></div>
            <div class="flex items-center justify-between mt-3 text-base"><span class="font-semibold">Total</span><span id="sum-total" class="text-white font-semibold">Rp 0</span></div>
          </div>
          <div class="mt-5 grid grid-cols-1 gap-3">
            <button id="place-order" type="button" class="btn btn-primary">Buat Pesanan</button>
            <a href="{{ route('cart') }}" class="btn btn-ghost text-center">Kembali ke Keranjang</a>
          </div>
          <div class="mt-3 text-xs text-white/50">Dengan menekan "Buat Pesanan", Anda menyetujui Syarat & Ketentuan kami.</div>
        </div>
      </aside>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function(){
  const fmt = (n)=> new Intl.NumberFormat('id-ID').format(n||0);
  const listEl = document.getElementById('summary-list');
  const emptyEl = document.getElementById('empty-state');
  const form = document.getElementById('checkout-form');
  const sumSubtotal = document.getElementById('sum-subtotal');
  const sumShip = document.getElementById('sum-ship');
  const sumDisc = document.getElementById('sum-disc');
  const sumTotal = document.getElementById('sum-total');
  const courierEl = document.getElementById('courier');
  const serviceEl = document.getElementById('service');
  const etaEl = document.getElementById('eta');
  const BTN = document.getElementById('place-order');

  const SERVICES = {
    jne: [
      { code:'REG', label:'REG (2-4 hari)', cost:29000, eta:'2-4 hari' },
      { code:'YES', label:'YES (1-2 hari)', cost:49000, eta:'1-2 hari' },
    ],
    jnt: [
      { code:'REG', label:'Reguler (2-4 hari)', cost:27000, eta:'2-4 hari' },
      { code:'EZ',  label:'Express (1-2 hari)', cost:45000, eta:'1-2 hari' },
    ],
    sicepat: [
      { code:'REG', label:'Reguler (2-4 hari)', cost:28000, eta:'2-4 hari' },
      { code:'GOKIL', label:'Cargo (3-7 hari)', cost:65000, eta:'3-7 hari' },
    ],
  };

  function loadServices(){
    const key = courierEl.value;
    const opts = SERVICES[key] || [];
    serviceEl.innerHTML = '';
    opts.forEach(o=>{
      const op = document.createElement('option');
      op.value = o.code; op.textContent = o.label; op.dataset.cost = String(o.cost); op.dataset.eta = o.eta; serviceEl.appendChild(op);
    });
    updateCosts();
  }

  function getCart(){ return (window.AeroCart && AeroCart.readCart()) || []; }

  function renderList(items){
    listEl.innerHTML = '';
    items.forEach(it=>{
      const row = document.createElement('div');
      row.className = 'flex items-center justify-between text-sm';
      const left = document.createElement('div');
      left.innerHTML = '<div class="font-medium">'+it.name+'</div><div class="text-white/60 text-xs">x'+(it.qty||1)+'</div>';
      const right = document.createElement('div');
      right.textContent = 'Rp '+fmt(it.price*(it.qty||1));
      row.appendChild(left); row.appendChild(right);
      listEl.appendChild(row);
    });
  }

  function calcSubtotal(items){ return items.reduce((n,i)=> n + (i.price*(i.qty||1)), 0); }

  function shippingCost(){
    const sel = serviceEl.options[serviceEl.selectedIndex];
    let cost = sel ? Number(sel.dataset.cost||0) : 0;
    const zip = (document.getElementById('zip').value||'').trim();
    // Surcharge sederhana untuk wilayah luar Jawa (contoh kasar): kode pos mulai 8/9
    if(/^\s*[89]/.test(zip)) cost += 10000;
    return cost;
  }

  function updateCosts(){
    const items = getCart();
    const sub = calcSubtotal(items);
    const ship = shippingCost();
    const disc = 0;
    sumSubtotal.textContent = 'Rp '+fmt(sub);
    sumShip.textContent = 'Rp '+fmt(ship);
    sumDisc.textContent = 'Rp '+fmt(disc);
    sumTotal.textContent = 'Rp '+fmt(sub + ship - disc);
    const sel = serviceEl.options[serviceEl.selectedIndex];
    etaEl.textContent = 'Perkiraan tiba: ' + (sel ? sel.dataset.eta : '-');
  }

  function init(){
    const items = getCart();
    if(items.length === 0){ emptyEl.classList.remove('hidden'); form.classList.add('hidden'); return; }
    renderList(items);
    loadServices();
    ['zip','province','city','district'].forEach(id=>{
      const el = document.getElementById(id); el.addEventListener('input', updateCosts);
    });
    courierEl.addEventListener('change', loadServices);
    serviceEl.addEventListener('change', updateCosts);
    BTN.addEventListener('click', function(){
      // Validasi minimum
      if(!form.checkValidity()){ form.reportValidity(); return; }
      // Siapkan payload items (slug, qty) untuk backend
      const items = getCart().map(i=> ({ slug:i.slug, qty:i.qty||1 }));
      document.getElementById('items_json').value = JSON.stringify(items);
      form.submit();
    });
  }

  init();
})();
</script>
@endpush

@extends('layouts.drone')
@section('title','AeroBlack — Keranjang')
@section('content')
<section>
  <div class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-semibold mb-6">Keranjang</h1>
    <div id="cart-empty" class="text-white/70 hidden">Keranjang Anda kosong.</div>
    <div id="cart-list" class="space-y-4"></div>
    <div id="cart-summary" class="mt-6 hidden">
      <div class="flex items-center justify-between text-lg">
        <div>Total</div>
        <div id="cart-total">Rp 0</div>
      </div>
      <div class="mt-4 flex gap-3">
        <button class="btn btn-ghost" onclick="AeroCart.clearCart(); renderCart();">Kosongkan</button>
        <a class="btn btn-primary" href="{{ route('checkout') }}">Checkout</a>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
function formatRupiah(n){return new Intl.NumberFormat('id-ID').format(n);}
function renderCart(){
  const listEl = document.getElementById('cart-list');
  const emptyEl = document.getElementById('cart-empty');
  const summaryEl = document.getElementById('cart-summary');
  const totalEl = document.getElementById('cart-total');
  const items = (window.AeroCart && AeroCart.readCart()) || [];
  listEl.innerHTML = '';
  if(items.length === 0){ emptyEl.classList.remove('hidden'); summaryEl.classList.add('hidden'); return; }
  emptyEl.classList.add('hidden');
  let total = 0;
  items.forEach(item=>{
    const line = document.createElement('div');
    line.className = 'card p-4 flex items-center justify-between';
    const left = document.createElement('div');
    left.innerHTML = '<div class="font-semibold">'+item.name+'</div><div class="text-white/60 text-sm">'+item.slug+'</div>';
    const right = document.createElement('div');
    right.className = 'flex items-center gap-3';
    const qty = document.createElement('div'); qty.textContent = 'x'+(item.qty||1);
    const price = document.createElement('div'); price.textContent = 'Rp '+formatRupiah(item.price*(item.qty||1));
    const rm = document.createElement('button'); rm.className='btn btn-ghost text-xs'; rm.textContent='Hapus'; rm.onclick=()=>{AeroCart.removeFromCart(item.slug); renderCart();};
    right.appendChild(qty); right.appendChild(price); right.appendChild(rm);
    line.appendChild(left); line.appendChild(right);
    listEl.appendChild(line);
    total += item.price*(item.qty||1);
  });
  totalEl.textContent = 'Rp '+formatRupiah(total);
  summaryEl.classList.remove('hidden');
}
renderCart();
</script>
@endpush

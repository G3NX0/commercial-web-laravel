@extends('layouts.drone')
@section('title','AeroBlack - Pesanan Dibuat')
@section('content')
<section class="mt-2">
  <div class="max-w-5xl mx-auto px-6 py-12">
    <div class="card p-8">
      <div class="text-2xl font-semibold">Terima kasih! Pesanan Anda telah dibuat</div>
      <p class="mt-2 text-white/70">Kami telah menerima detail pesanan Anda. Tim kami akan memproses pengiriman sesuai kurir dan layanan yang dipilih.</p>

      <div id="order-wrap" class="mt-6 grid gap-6 md:grid-cols-2">
        <div>
          <div class="font-medium">Ringkasan</div>
          <div id="items" class="mt-3 space-y-2 text-sm">
            @isset($order)
              @foreach($order->items as $it)
                <div class="flex items-center justify-between">
                  <div>{{ $it->name }} <span class="text-white/60">x{{ $it->qty }}</span></div>
                  <div>Rp {{ number_format($it->price * $it->qty, 0, ',', '.') }}</div>
                </div>
              @endforeach
            @endisset
          </div>
        </div>
        <div>
          <div class="font-medium">Pengiriman & Pembayaran</div>
          <div id="ship" class="mt-3 text-sm text-white/80">
            @isset($order)
              <div>No. Pesanan: <span class="text-white">{{ $order->order_number }}</span></div>
              <div>Kurir: <span class="text-white">{{ strtoupper($order->courier_provider) }} - {{ $order->courier_service }}</span></div>
              <div>ETA: <span class="text-white">{{ $order->courier_eta }}</span></div>
              <div>Nama: <span class="text-white">{{ $order->customer_name }}</span></div>
              <div>HP: <span class="text-white">{{ $order->phone }}</span></div>
              <div>Alamat: <span class="text-white">{{ $order->address }}, {{ $order->district }}, {{ $order->city }}, {{ $order->province }} {{ $order->zip }}</span></div>
              <div>Pembayaran: <span class="text-white">{{ strtoupper($order->payment_method) }}</span></div>
            @endisset
          </div>
          <div class="mt-3 font-medium">Total</div>
          <div id="total" class="text-xl mt-1">@isset($order) Rp {{ number_format($order->total, 0, ',', '.') }} @else Rp 0 @endisset</div>
        </div>
      </div>

      <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('products') }}" class="btn btn-primary">Lanjut Belanja</a>
        <a href="{{ route('home') }}" class="btn btn-ghost">Kembali ke Beranda</a>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
try{ window.AeroCart && AeroCart.clearCart(); }catch{}
</script>
@endpush

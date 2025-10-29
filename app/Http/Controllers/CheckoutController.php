<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'phone' => ['required','string','max:32'],
            'email' => ['nullable','email','max:255'],
            'province' => ['required','string','max:255'],
            'city' => ['required','string','max:255'],
            'district' => ['required','string','max:255'],
            'zip' => ['required','string','max:16'],
            'address' => ['required','string','max:2000'],
            'note' => ['nullable','string','max:500'],
            'courier' => ['required','string','max:50'],
            'service' => ['required','string','max:50'],
            'payment' => ['required','string','max:50'],
            'items' => ['required','string'],
        ]);

        $items = json_decode($data['items'], true);
        if (!is_array($items) || empty($items)) {
            return back()->withErrors(['items' => 'Keranjang kosong atau tidak valid'])->withInput();
        }

        $catalog = collect((array) Config::get('products.list', []));
        $normalized = [];
        foreach ($items as $it) {
            $slug = (string) Arr::get($it, 'slug');
            $qty = (int) (Arr::get($it, 'qty', 1) ?: 1);
            if ($slug === '' || $qty <= 0) continue;
            $product = $catalog->firstWhere('slug', $slug);
            if (!$product) continue;
            $normalized[] = [
                'slug' => $slug,
                'name' => (string) Arr::get($product, 'name'),
                'price' => (int) Arr::get($product, 'price', 0),
                'qty' => $qty,
            ];
        }
        if (empty($normalized)) {
            return back()->withErrors(['items' => 'Produk tidak ditemukan'])->withInput();
        }

        $subtotal = collect($normalized)->reduce(fn($n,$i)=> $n + ($i['price'] * $i['qty']), 0);

        // Simple shipping cost map (sync with front-end)
        $shipMap = [
            'jne' => [ 'REG' => 29000, 'YES' => 49000 ],
            'jnt' => [ 'REG' => 27000, 'EZ' => 45000 ],
            'sicepat' => [ 'REG' => 28000, 'GOKIL' => 65000 ],
        ];
        $provider = strtolower($data['courier']);
        $service = strtoupper($data['service']);
        $baseShip = (int) ($shipMap[$provider][$service] ?? 0);
        $surcharge = preg_match('/^\s*[89]/', $data['zip']) ? 10000 : 0;
        $shipping = $baseShip + $surcharge;
        $discount = 0;
        $total = $subtotal + $shipping - $discount;

        $order = Order::create([
            'customer_name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'province' => $data['province'],
            'city' => $data['city'],
            'district' => $data['district'],
            'zip' => $data['zip'],
            'address' => $data['address'],
            'note' => $data['note'] ?? null,
            'courier_provider' => $provider,
            'courier_service' => $service,
            'courier_eta' => $this->etaText($provider, $service),
            'payment_method' => $data['payment'],
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'discount' => $discount,
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($normalized as $n) {
            OrderItem::create([
                'order_id' => $order->id,
                'slug' => $n['slug'],
                'name' => $n['name'],
                'price' => $n['price'],
                'qty' => $n['qty'],
            ]);
        }

        // Generate human-friendly order number using date + id
        $order->order_number = 'AB-'.now()->format('Ymd').'-'.str_pad((string)$order->id, 4, '0', STR_PAD_LEFT);
        $order->save();

        // Clear cart on client after redirect; server side just redirects
        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    public function success(Order $order)
    {
        return view('checkout-success', compact('order'));
    }

    protected function etaText(string $provider, string $service): string
    {
        $map = [
            'jne' => [ 'REG' => '2-4 hari', 'YES' => '1-2 hari' ],
            'jnt' => [ 'REG' => '2-4 hari', 'EZ' => '1-2 hari' ],
            'sicepat' => [ 'REG' => '2-4 hari', 'GOKIL' => '3-7 hari' ],
        ];
        return $map[$provider][$service] ?? '-';
    }
}


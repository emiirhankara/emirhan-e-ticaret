<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiparisKonum;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Ürünü oturum sepetine ekler.
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $productId = $request->product_id;
        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            $cart[$productId] = true;
            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'distinct_count' => count($cart),
            'message' => 'Ürün sepete eklendi!'
        ]);
    }

    /**
     * Mevcut farklı ürün sayısını döndürür.
     */
    public function getCount()
    {
        $cart = session()->get('cart', []);
        return response()->json([
            'distinct_count' => count($cart)
        ]);
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Sepet temizlendi.');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();

        // Kullanıcı giriş yapmışsa kayıtlı konumlarını çek
        $siparisKonumlar = collect();
        if (auth()->check()) {
            $siparisKonumlar = SiparisKonum::where('user_id', auth()->id())
                ->orderByDesc('is_default')
                ->orderByDesc('created_at')
                ->get();
        }

        return view('sepetim', compact('products', 'siparisKonumlar'));
    }

    /**
     * Kapıda ödeme için yeni teslimat konumu kaydet.
     */
    public function saveKonum(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Giriş yapmalısınız.'], 401);
        }

        $request->validate([
            'il'      => 'required|string|max:100',
            'ilce'    => 'required|string|max:100',
            'adres'   => 'required|string|max:500',
            'kapi_no' => 'nullable|string|max:50',
            'telefon' => 'required|string|max:20',
        ]);

        // Eğer is_default işaretlendiyse diğerlerini kaldır
        if ($request->boolean('is_default')) {
            SiparisKonum::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        $konum = SiparisKonum::create([
            'user_id'    => auth()->id(),
            'il'         => $request->il,
            'ilce'       => $request->ilce,
            'adres'      => $request->adres,
            'kapi_no'    => $request->kapi_no,
            'telefon'    => $request->telefon,
            'is_default' => $request->boolean('is_default'),
        ]);

        return response()->json([
            'success' => true,
            'konum'   => $konum,
        ]);
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()->with('items')->orderBy('created_at', 'desc')->get();
        $currentOrders = $orders->where('payment_status', 'unpaid');
        $previousOrders = $orders->where('payment_status', 'paid');

        return view('orders', compact('currentOrders', 'previousOrders'));
    }

    /**
     * Ürünü oturum sepetinden kaldırır.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $productId = $request->product_id;
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        if (empty($cart)) {
            session()->forget('cart');
        } else {
            session()->put('cart', $cart);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'distinct_count' => count($cart),
                'message' => 'Ürün sepetten çıkarıldı!'
            ]);
        }

        return redirect()->back()->with('success', 'Ürün sepetten çıkarıldı.');
    }

    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Sipariş vermek için lütfen önce giriş yapın.');
        }

        $paymentMethod = $request->input('payment_method');

        if ($paymentMethod === 'credit_card') {
            $request->validate([
                'cc_name'   => ['required'],
                'cc_number' => ['required'],
                'cc_expiry' => ['required'],
                'cc_cvv'    => ['required'],
            ]);
        }

        if ($paymentMethod === 'cash_on_delivery') {
            $request->validate([
                'il'      => 'required',
                'ilce'    => 'required',
                'adres'   => 'required',
                'telefon' => 'required',
            ]);

            // Konumu siparis_konum tablosuna kaydet (eğer daha önce kaydedilmemişse)
            $existingKonum = SiparisKonum::where('user_id', auth()->id())
                ->where('il', $request->il)
                ->where('ilce', $request->ilce)
                ->where('adres', $request->adres)
                ->where('telefon', $request->telefon)
                ->first();

            if (!$existingKonum) {
                SiparisKonum::create([
                    'user_id'    => auth()->id(),
                    'il'         => $request->il,
                    'ilce'       => $request->ilce,
                    'adres'      => $request->adres,
                    'kapi_no'    => $request->kapi_no,
                    'telefon'    => $request->telefon,
                    'is_default' => SiparisKonum::where('user_id', auth()->id())->count() === 0,
                ]);
            }
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Sepetiniz boş.');
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();

        if ($products->isEmpty()) {
            return redirect()->back()->with('error', 'Sepetinizdeki ürünler bulunamadı.');
        }

        $totalPrice = 0;
        foreach ($products as $product) {
            $itemPrice = $product->price;
            if ($product->is_campaign && $product->discount_rate > 0) {
                $itemPrice = $product->price * (1 - $product->discount_rate / 100);
            }
            $totalPrice += $itemPrice;
        }

        $paymentStatus = in_array($paymentMethod, ['bank_transfer', 'cash_on_delivery'], true) ? 'unpaid' : 'paid';

        // Create Order
        $order = \App\Models\Order::create([
            'user_id'        => auth()->id(),
            'total_price'    => $totalPrice,
            'payment_status' => $paymentStatus,
            'payment_method' => $paymentMethod,
            'il'             => $request->il,
            'ilce'           => $request->ilce,
            'adres'          => $request->adres,
            'kapi_no'        => $request->kapi_no,
            'telefon'        => $request->telefon,
        ]);

        // Create Order Items
        foreach ($products as $product) {
            $itemPrice = $product->price;
            if ($product->is_campaign && $product->discount_rate > 0) {
                $itemPrice = $product->price * (1 - $product->discount_rate / 100);
            }

            \App\Models\OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'price'        => $itemPrice,
            ]);
        }

        // Sepeti temizle
        session()->forget('cart');

        $message = $paymentStatus === 'paid'
            ? 'Ödemeniz başarıyla alındı ve siparişiniz oluşturuldu! Sipariş ID: #' . $order->id
            : 'Siparişiniz onay beklemek üzere oluşturuldu! Sipariş ID: #' . $order->id;

        return redirect()->route('home')->with('success', $message);
    }
}

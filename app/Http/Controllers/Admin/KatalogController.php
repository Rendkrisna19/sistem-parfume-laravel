<?php

namespace App\Http\Controllers\Admin; // Namespace harus ada \Admin

use App\Http\Controllers\Controller; // WAJIB: Import base controller agar 'extends Controller' tidak error
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    // Halaman Utama Katalog
    public function index()
    {
        $products = Product::all();
        return view('katalog.index', compact('products'));
    }

    // Halaman Keranjang Belanja
    public function cart()
    {
        return view('katalog.cart');
    }

    // Halaman Form Checkout
    public function checkout()
    {
        return view('katalog.checkout');
    }

    // Proses Checkout ke Midtrans
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'postal_code' => 'required|string',
            'cart_data' => 'required' 
        ]);

        $cart = json_decode($request->cart_data, true);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong!');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        // Dummy Ongkir
        $ongkirList = ['Sumatera Utara' => 15000, 'DKI Jakarta' => 20000, 'Jawa Barat' => 25000, 'Lainnya' => 50000];
        $shipping_cost = $ongkirList[$request->province] ?? 50000;
        $grand_total = $subtotal + $shipping_cost;

        $invoice_number = 'PL-' . time() . '-' . Auth::id(); 
        
        $transaction = Transaction::create([
            'invoice_number' => $invoice_number,
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'province' => $request->province,
            'city' => $request->city,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping_cost,
            'grand_total' => $grand_total,
            'status' => 'menunggu_bayar',
            'expired_at' => now()->addMinutes(10)
        ]);

        foreach ($cart as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'qty' => $item['qty'],
            ]);
        }

        // Setup Midtrans
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        \Midtrans\Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
        \Midtrans\Config::$is3ds = env('MIDTRANS_IS_3DS', true);

        $params = [
            'transaction_details' => [
                'order_id' => $invoice_number,
                'gross_amount' => round($grand_total),
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => Auth::user()->email,
                'phone' => $request->phone,
            ],
            'custom_expiry' => [
                'start_time' => date("Y-m-d H:i:s O"),
                'unit' => 'minute',
                'duration' => 10 
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $transaction->update(['snap_token' => $snapToken]);

        return redirect()->route('orders.show', $transaction->id);
    }

    public function profile() { return view('katalog.profile'); }
// Halaman Pesanan Saya (History)
    public function orders() 
    { 
        // Ambil data transaksi milik user yang sedang login, urutkan dari yang paling baru
        $transactions = Transaction::with('items')
                            ->where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('katalog.orders', compact('transactions')); 
    }    public function showOrder($id) {
        $transaction = Transaction::with('items')->findOrFail($id);
        return view('katalog.show_order', compact('transaction'));
    }

    public function callback(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        
        // Verifikasi keamanan bahwa ini benar-benar dari Midtrans
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            // Cari transaksi berdasarkan invoice_number yang dikirim Midtrans
            $transaction = Transaction::where('invoice_number', $request->order_id)->first();
            
            if ($transaction) {
                // Jika pembayaran berhasil (settlement/capture)
                if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                    $transaction->update(['status' => 'sedang_dikemas']);
                } 
                // Jika pembayaran dibatalkan, ditolak, atau expired (lewat 10 menit)
                elseif ($request->transaction_status == 'cancel' || $request->transaction_status == 'deny' || $request->transaction_status == 'expire') {
                    $transaction->update(['status' => 'batal']);
                }
            }
        }

        // Harus me-return response 200 agar Midtrans tahu pesan sudah diterima
        return response()->json(['message' => 'Callback diterima']);
    }

    public function updateStatusLocal($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Ubah statusnya jadi sedang dikemas
        if ($transaction->status == 'menunggu_bayar') {
            $transaction->update(['status' => 'sedang_dikemas']);
        }

        return response()->json(['success' => true]);
    }

    

}
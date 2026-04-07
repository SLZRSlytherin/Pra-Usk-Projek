<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Digunakan untuk Database Transaction

class CheckoutController extends Controller
{
    /**
     * Memproses data dari keranjang menjadi Pesanan (Order).
     */
    public function process()
    {
        // 1. Ambil semua isi keranjang user yang sedang login
        $carts = Cart::with('book')->where('user_id', Auth::id())->get();

        // 2. Validasi: Cegah checkout jika keranjang kosong
        if ($carts->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        // 3. Hitung total pembayaran seluruhnya
        $totalPayment = $carts->sum('total_price');

        $shortUnique = strtoupper(substr(uniqid(), 5, 8)); 
        $orderCode = 'INV-' . date('Ymd') . '-' . $shortUnique;

        // 5. DATABASE TRANSACTION
        // Ini adalah Best Practice. Jika di tengah proses ada error (misal tiba-tiba database mati),
        // semua perubahan (stok, keranjang) akan dibatalkan agar tidak terjadi data korup.
        try {
            DB::beginTransaction();

            // A. Buat data Order utama
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_code' => $orderCode,
                'total_payment' => $totalPayment,
                'status' => 'Pending', // Status awal selalu Pending
                'payment_method' => 'Payment at Delivery', // Sesuai skenario
            ]);

            // B. Pindahkan isi keranjang ke OrderDetail DAN kurangi stok buku
            foreach ($carts as $cart) {
                // Simpan ke detail pesanan
                OrderDetail::create([
                    'order_id' => $order->id,
                    'book_id' => $cart->book_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->book->price,
                    'subtotal' => $cart->total_price,
                ]);

                // Kurangi stok buku
                $book = Book::find($cart->book_id);
                $book->stock = $book->stock - $cart->quantity;
                $book->save();
            }

            // C. Hapus keranjang belanja milik user ini karena sudah di-checkout
            Cart::where('user_id', Auth::id())->delete();

            DB::commit(); // Simpan semua perubahan secara permanen

            // Lempar ke halaman sukses
            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua perubahan jika terjadi error
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman sukses setelah checkout.
     */
    public function success($order_id)
    {
        // Pastikan order ini milik user yang sedang login agar tidak bisa diintip orang lain
        $order = Order::where('id', $order_id)->where('user_id', Auth::id())->firstOrFail();
        
        return view('checkout.success', compact('order'));
    }

    /**
     * Menampilkan riwayat pesanan user (List Order).
     */
    public function history()
    {
        // Ambil semua riwayat pesanan milik user
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('checkout.history', compact('orders'));
    }
}
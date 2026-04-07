<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman Keranjang Belanja.
     */
    public function index()
    {
        // Ambil data keranjang milik user yang sedang login, beserta data bukunya
        $carts = Cart::with('book')->where('user_id', Auth::id())->latest()->get();
        
        return view('cart.index', compact('carts'));
    }

    /**
     * Memasukkan buku ke dalam keranjang.
     */
    public function store($book_id)
    {
        // Cari data buku berdasarkan ID
        $book = Book::findOrFail($book_id);

        // Cek apakah stok masih ada
        if ($book->stock < 1) {
            return redirect()->back()->with('error', 'Mohon maaf, stok buku habis.');
        }

        // Cek apakah buku ini sudah ada di keranjang user
        $cart = Cart::where('user_id', Auth::id())->where('book_id', $book_id)->first();

        if ($cart) {
            // Jika sudah ada, tambah quantity-nya
            // Cek dulu apakah stok mencukupi untuk ditambah
            if ($book->stock > $cart->quantity) {
                $cart->quantity += 1;
                $cart->total_price = $cart->quantity * $book->price;
                $cart->save();
            } else {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk menambah pesanan.');
            }
        } else {
            // Jika belum ada, buat data baru di keranjang
            Cart::create([
                'user_id' => Auth::id(),
                'book_id' => $book_id,
                'quantity' => 1,
                'total_price' => $book->price
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    /**
     * Menghapus item dari keranjang.
     */
    public function destroy($id)
    {
        $cart = Cart::findOrFail($id);
        
        // Pastikan hanya pemilik keranjang yang bisa menghapusnya
        if ($cart->user_id == Auth::id()) {
            $cart->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Buku dihapus dari keranjang.');
    }
}
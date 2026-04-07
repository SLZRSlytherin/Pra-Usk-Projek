<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan masuk.
     */
    public function index()
    {
        // Eager load relasi 'user' agar kita tahu pesanan ini milik siapa
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan rincian (detail) dari sebuah pesanan.
     */
    public function show(Order $order)
    {
        // Eager load user, detail pesanan, dan buku di dalam detail pesanan tersebut
        $order->load('user', 'orderDetails.book');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Memperbarui status pesanan dan no resi.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
            'resi' => 'nullable|string|max:30'
        ]);

        $order->update([
            'status' => $request->status,
            'resi' => $request->resi
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
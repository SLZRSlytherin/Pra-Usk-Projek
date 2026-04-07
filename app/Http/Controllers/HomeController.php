<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category; // Wajib import model Category
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan katalog buku di halaman dashboard user.
     */
    public function index(Request $request)
    {
        // Ambil semua kategori untuk ditampilkan di sidebar
        $categories = Category::orderBy('name', 'asc')->get();

        // Siapkan query pencarian buku
        $query = Book::with('category')->latest();

        // 1. Filter berdasarkan Kategori (jika user mengklik sidebar)
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        // 2. Filter berdasarkan Kotak Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $keyword = $request->search;
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('author', 'like', "%{$keyword}%")
                  ->orWhere('publisher', 'like', "%{$keyword}%");
            });
        }

        // Ambil datanya (12 buku per halaman)
        $books = $query->paginate(12);

        // Lempar data books dan categories ke view
        return view('dashboard', compact('books', 'categories'));
    }
}
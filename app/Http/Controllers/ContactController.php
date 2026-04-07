<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Menampilkan halaman About Us.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Menampilkan form Contact to Admin.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Menyimpan pesan ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:100',
            'message' => 'required|string',
        ]);

        Contact::create([
            'sender_id' => Auth::id(), // ID user yang sedang login
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim ke Admin. Terima kasih!');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Menampilkan daftar pesan masuk dari user.
     */
    public function index()
    {
        // Eager load relasi 'sender' (pengirim)
        $messages = Contact::with('sender')->latest()->get();
        return view('admin.contacts.index', compact('messages'));
    }
}

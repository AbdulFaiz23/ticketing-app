<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TipePembayaran;

class EventController extends Controller
{
    public function show(Event $event)
    {
        $event->load(['tikets', 'kategori', 'user']);
        // Daftar tipe pembayaran untuk pilihan di modal checkout
        $tipePembayarans = TipePembayaran::orderBy('nama')->get();

        return view('events.show', compact('event', 'tipePembayarans'));
    }
}

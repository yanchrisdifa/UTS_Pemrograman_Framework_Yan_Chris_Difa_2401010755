<?php

namespace App\Http\Controllers;

use App\Models\GuestConfirmation;
use Illuminate\Http\Request;

class GuestConfirmationController extends Controller
{
    /**
     * Display the guest confirmation form.
     */
    public function index()
    {
        return view('guest-confirmation.form');
    }

    /**
     * Store guest confirmation data.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'konfirmasi_kehadiran' => 'required|in:Iya,Tidak',
        ]);

        GuestConfirmation::create($validated);

        return redirect()->route('guest-confirmation.index')
            ->with('success', 'Terima kasih! Konfirmasi kehadiran Anda telah tersimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    // ===== FORM PENDAFTARAN =====
    public function formPendaftaran()
    {
        return view('pendaftaran');
    }

    public function prosesPendaftaran(Request $request)
    {
        $data = [
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'divisi' => $request->divisi,
            'alasan' => $request->alasan
        ];

        session(['pendaftaran' => $data]);

        return redirect('/hasil-pendaftaran');
    }

    public function hasilPendaftaran()
    {
        $data = session('pendaftaran');
        return view('hasil_pendaftaran', compact('data'));
    }

    // ===== ASPIRASI =====
    public function formAspirasi()
    {
        return view('aspirasi');
    }

 public function prosesAspirasi(Request $request)
{
    $data = [
        'nama' => $request->nama ? $request->nama : "Anonim",
        'kategori' => $request->kategori,
        'isi' => $request->isi
    ];

    session(['aspirasi' => $data]);

    return redirect('/hasil-aspirasi');
}

    public function hasilAspirasi()
    {
        $data = session('aspirasi');
        return view('hasil_aspirasi', compact('data'));
    }
}
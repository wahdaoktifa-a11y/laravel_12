<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnggotaController extends Controller
{

    public function index()
    {
        $anggota = session('anggota', []);

        return view(
            'admin.dashboard',
            compact('anggota')
        );
    }

    public function create()
    {
        return view('admin.tambah');
    }

    public function store(Request $request)
    {
        $anggota = session('anggota', []);

        $anggota[] = [

            'id' => time(),

            'nama' => $request->nama,

            'nim' => $request->nim,

            'angkatan' => $request->angkatan,

            'alamat' => $request->alamat,

            'whatsapp' => $request->whatsapp
        ];

        session([
            'anggota' => $anggota
        ]);

        return redirect('/dashboard/admin')
        ->with(
            'success',
            'Data anggota berhasil ditambahkan'
        );
    }

    public function show($id)
    {
        $anggota = session('anggota', []);

        foreach($anggota as $a){

            if($a['id'] == $id){

                return view(
                    'admin.detail',
                    compact('a')
                );
            }
        }
    }

    public function edit($id)
    {
        $anggota = session('anggota', []);

        foreach($anggota as $a){

            if($a['id'] == $id){

                return view(
                    'admin.edit',
                    compact('a')
                );
            }
        }
    }

    public function update(Request $request, $id)
    {
        $anggota = session('anggota', []);

        foreach($anggota as $key => $a){

            if($a['id'] == $id){

                $anggota[$key]['nama']
                = $request->nama;

                $anggota[$key]['nim']
                = $request->nim;

                $anggota[$key]['angkatan']
                = $request->angkatan;

                $anggota[$key]['alamat']
                = $request->alamat;

                $anggota[$key]['whatsapp']
                = $request->whatsapp;
            }
        }

        session([
            'anggota' => $anggota
        ]);

        return redirect('/dashboard/admin')
        ->with(
            'success',
            'Data berhasil diupdate'
        );
    }


    public function destroy($id)
    {
        $anggota = session('anggota', []);

        foreach($anggota as $key => $a){

            if($a['id'] == $id){

                unset($anggota[$key]);
            }
        }

        session([
            'anggota' => $anggota
        ]);

        return redirect('/dashboard/admin')
        ->with(
            'success',
            'Data berhasil dihapus'
        );
    }
}
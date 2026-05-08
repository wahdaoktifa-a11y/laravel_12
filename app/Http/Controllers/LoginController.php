<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cookie;

class LoginController extends Controller
{

    private $mahasiswa = [

        [
            'nim' => '241001001',
            'password' => '12345',
            'nama' => 'wanda oktifa',
            'angkatan' => '2022',
            'alamat' => 'Jl. Pendidikan No.10',
            'whatsapp' => '084790641839'
        ],

    ];


    public function loginAdmin()
    {
        return view('auth.login-admin');
    }

    public function prosesLoginAdmin(Request $request)
    {
        if(
            $request->username == 'admin' &&
            $request->password == 'admin123'
        ){

            session([
                'admin' => true
            ]);

            return redirect('/dashboard/admin')
            ->with('success', 'Berhasil login sebagai Admin');
        }

        return back()->with(
            'error',
            'Username atau Password salah'
        );
    }

    public function logoutAdmin()
    {
        session()->forget('admin');

        return redirect('/login/admin');
    }


    public function loginMahasiswa()
    {
        return view('auth.login-mahasiswa');
    }

    public function prosesLoginMahasiswa(Request $request)
    {

        foreach($this->mahasiswa as $mhs){

            if(
                $request->nim == $mhs['nim'] &&
                $request->password == $mhs['password']
            ){

                Cookie::queue(
                    'nim',
                    $mhs['nim'],
                    60
                );

                return redirect('/dashboard/mahasiswa')
                ->with(
                    'success',
                    'Berhasil login sebagai Mahasiswa'
                );
            }
        }

        return back()->with(
            'error',
            'NIM atau Password salah'
        );
    }

    public function dashboardMahasiswa()
    {
        $nim = Cookie::get('nim');

        if(!$nim){
            return redirect('/login/mahasiswa');
        }

        $data = null;

        foreach($this->mahasiswa as $mhs){

            if($mhs['nim'] == $nim){

                $data = $mhs;
            }
        }

        return view(
            'mahasiswa.dashboard',
            compact('data')
        );
    }

    public function logoutMahasiswa()
    {
        Cookie::queue(
            Cookie::forget('nim')
        );

        return redirect('/login/mahasiswa');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data_mahasiswa = [
            [
                'nama' => 'Robbih Fisabilillah',
                'nim' => '09020182428013',
                'jurusan' => 'Komputerisasi Akuntansi',
                'status' => 'Aktif'
            ],
            
        ];

        return view('mahasiswa.index', ['mahasiswa' => $data_mahasiswa]);
    }
}
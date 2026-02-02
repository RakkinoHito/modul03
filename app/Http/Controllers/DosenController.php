<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{ 
    public function index()
    {
        $data_dosen = [
            [
                'nama' => ' Muhammad Husni Syahbani',
                'matkul' => 'Pemrograman Web 2',
                'status' => 'Aktif'
            ],
        ];
        return view('dosen.index', ['dosen' => $data_dosen]);
    }
}
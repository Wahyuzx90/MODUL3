<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
    $data = [
        'nama' => 'Budi',
        'nim'  => '2023001'
    ];

        return view('dosen.index', $data);
    }
}

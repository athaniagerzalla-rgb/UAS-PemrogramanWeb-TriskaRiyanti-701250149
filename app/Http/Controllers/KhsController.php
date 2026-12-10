<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KhsController extends Controller
{
    public function mahasiswa()
    {
        return view('khs.mahasiswa');
    }

    public function dosen()
    {
        return view('khs.dosen');
    }

    public function matakuliah()
    {
        return view('khs.matakuliah');
    }
}
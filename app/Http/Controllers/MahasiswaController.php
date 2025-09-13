<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaControler extends Controller
{
    public function store(Request$request)
    {
        Mahasiswa::create(
            $request->only('nama', 'nim'));
        return redirect()->back();
    }
}
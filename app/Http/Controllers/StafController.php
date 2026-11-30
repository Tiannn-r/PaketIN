<?php

namespace App\Http\Controllers;

use App\Models\User;

class StafController extends Controller
{
    public function index()
    {
        $daftarStaf = User::query()
            ->select(['id', 'nama', 'username', 'role'])
            ->orderBy('role')
            ->orderBy('nama')
            ->get();

        return view('staf.index', compact('daftarStaf'));
    }
}

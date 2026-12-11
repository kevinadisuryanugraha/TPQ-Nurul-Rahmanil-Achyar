<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        $pengumumans = Pengumuman::with('admin')
            ->activeFor($student->current_level_id)
            ->latest()
            ->get();

        return view('murid.pengumuman.index', compact('pengumumans'));
    }
}

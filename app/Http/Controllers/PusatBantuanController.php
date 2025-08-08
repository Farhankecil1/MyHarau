<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PusatBantuan;

class PusatBantuanController extends Controller
{
    // Menampilkan semua data pusat bantuan
    public function index()
    {
        $bantuan = PusatBantuan::all();
        return view('bantuan.index', compact('bantuan'));
    }
    
    // Menampilkan halaman peta layanan
    public function petaLayanan()
    {
        $bantuan = PusatBantuan::all();
        return view('bantuan.peta-layanan', compact('bantuan'));
    }
}

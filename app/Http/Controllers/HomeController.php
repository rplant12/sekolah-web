<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jurusan;

class HomeController extends Controller
{
    public function index()
    {
        $beritaTerbaru = Berita::orderBy('tanggal', 'desc')->take(3)->get();
        $jurusanList = Jurusan::orderBy('urutan')->get();
        $galeriList = Galeri::orderBy('tanggal', 'desc')->take(3)->get();

        return view('pages.home', compact('beritaTerbaru', 'jurusanList', 'galeriList'));
    }
}
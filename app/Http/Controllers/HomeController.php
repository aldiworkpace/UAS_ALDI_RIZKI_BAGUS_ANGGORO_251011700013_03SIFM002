<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        $produks = Produk::paginate(4);
        return view('page.home', compact('produks'));
    }
}

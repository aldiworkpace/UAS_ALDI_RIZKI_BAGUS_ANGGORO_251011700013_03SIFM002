<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    //
    public function index()
    {
        $produks = Produk::paginate(4);
        return view('page.produk', compact('produks'));
    }
    public function show($id)
    {
        $produks = Produk::findOrFail($id);

        return view('page.detail_produk', compact('produks'));
    }
}

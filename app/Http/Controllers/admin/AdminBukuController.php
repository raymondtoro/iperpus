<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminBukuController extends Controller
{
    public function index()
{
    $buku = Buku::all();
    return view('admin.buku', compact('buku'));
}

}

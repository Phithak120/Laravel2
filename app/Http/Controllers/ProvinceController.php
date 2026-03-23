<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index()
    {
        return "Province Page";
    }

    public function phuket()
    {
        return view('phuket');
    }

    public function phangnga()
    {
        return view('phangnga');
    }

    public function krabi()
    {
        return view('krabi');
    }

    public function trang()
    {
        return view('trang');
    }
}

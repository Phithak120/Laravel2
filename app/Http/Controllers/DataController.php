<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index()
    {
        $color = array('red', 'green', 'blue');
        $data = array(
            'num1' => 10,
            'num2' => 20,
            'num3' => 30,
            'color' => $color
        );
        return view('data', $data);
    }
}

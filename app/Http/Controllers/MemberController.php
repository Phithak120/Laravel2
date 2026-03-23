<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return "Member Controller";
    }

    public function show($id)
    {
        return "Member ID: " . $id;
    }

    public function showProfile($id, $name)
    {
        return "Member Profile ID: " . $id . ", Name: " . $name;
    }
}

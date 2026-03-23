<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        return "Photo Index";
    }

    public function create()
    {
        return "Photo Create Form";
    }

    public function store(Request $request)
    {
        return "Photo Stored";
    }

    public function show(string $id)
    {
        return "Show Photo ID: " . $id;
    }

    public function edit(string $id)
    {
        return "Edit Photo ID: " . $id;
    }

    public function update(Request $request, string $id)
    {
        return "Update Photo ID: " . $id;
    }

    public function destroy(string $id)
    {
        return "Delete Photo ID: " . $id;
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\DataController;

// กลุ่ม Route ของจังหวัด [cite: 56-60]
Route::get('/province', [ProvinceController::class, 'index']);
Route::get('/phuket', [ProvinceController::class, 'phuket']);
Route::get('/phangnga', [ProvinceController::class, 'phangnga']);
Route::get('/krabi', [ProvinceController::class, 'krabi']);
Route::get('/trang', [ProvinceController::class, 'trang']);

// กลุ่ม Route ของสมาชิก [cite: 126, 153]
Route::get('/member', [MemberController::class, 'index']);
Route::get('/member/{id}/{name}', [MemberController::class, 'showProfile']);

// กลุ่ม Route ของรูปภาพ (แนะนำใช้ resource เพื่อความง่าย) [cite: 273]
Route::resource('photos', PhotoController::class);

Route::get('/data', [DataController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
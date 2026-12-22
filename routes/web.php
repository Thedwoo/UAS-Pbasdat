<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PenjualanController;

Route::get('/vendor', [VendorController::class, 'index']);
Route::get('/vendor/create', [VendorController::class, 'create']);
Route::post('/vendor/store', [VendorController::class, 'store']);
Route::get('/vendor/edit/{id}', [VendorController::class, 'edit']);
Route::post('/vendor/update', [VendorController::class, 'update']);
Route::post('/vendor/destroy', [VendorController::class, 'destroy']);

Route::get('/role', [RoleController::class, 'index']);
Route::get('/role/create', [RoleController::class, 'create']);
Route::post('/role/store', [RoleController::class, 'store']);
Route::get('/role/edit/{id}', [RoleController::class, 'edit']);
Route::post('/role/update', [RoleController::class, 'update']);
Route::post('/role/destroy', [RoleController::class, 'destroy']);

Route::get('/satuan', [SatuanController::class, 'index']);
Route::get('/satuan/create', [SatuanController::class, 'create']);
Route::post('/satuan/store', [SatuanController::class, 'store']);
Route::get('/satuan/edit/{id}', [SatuanController::class, 'edit']);
Route::post('/satuan/update', [SatuanController::class, 'update']);
Route::post('/satuan/destroy', [SatuanController::class, 'destroy']);

Route::get('/user', [UserController::class, 'index']);
Route::get('/user/create', [UserController::class, 'create']);
Route::post('/user/store', [UserController::class, 'store']);
Route::get('/user/edit/{id}', [UserController::class, 'edit']);
Route::post('/user/update', [UserController::class, 'update']);
Route::post('/user/destroy', [UserController::class, 'destroy']);

Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/create', [BarangController::class, 'create']);
Route::post('/barang/store', [BarangController::class, 'store']);
Route::get('/barang/edit/{id}', [BarangController::class, 'edit']);
Route::post('/barang/update', [BarangController::class, 'update']);
Route::post('/barang/destroy', [BarangController::class, 'destroy']);

Route::get('/margin', [MarginPenjualanController::class, 'index']);
Route::get('/margin/create', [MarginPenjualanController::class, 'create']);
Route::post('/margin/store', [MarginPenjualanController::class, 'store']);
Route::get('/margin/edit/{id}', [MarginPenjualanController::class, 'edit']);
Route::post('/margin/update', [MarginPenjualanController::class, 'update']);
Route::post('/margin/destroy', [MarginPenjualanController::class, 'destroy']);

Route::get('/pengadaan', [PengadaanController::class, 'index']);
Route::get('/pengadaan/create', [PengadaanController::class, 'create']);
Route::post('/pengadaan/store', [PengadaanController::class, 'store']);

Route::get('/penerimaan', [PenerimaanController::class, 'index']);
Route::get('/penerimaan/create', [PenerimaanController::class, 'create']);
Route::post('/penerimaan/store', [PenerimaanController::class, 'store']);
Route::get('/penerimaan/{idpengadaan}', [PenerimaanController::class, 'show']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/penjualan', [PenjualanController::class, 'index']);
Route::get('/penjualan/create', [PenjualanController::class, 'create']);
Route::post('/penjualan/store', [PenjualanController::class, 'store']);
Route::get('/penjualan/{id}', [PenjualanController::class, 'show']);

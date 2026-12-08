<?php

use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\FasilitasApiController;
use App\Http\Controllers\Api\MejaApiController;
use App\Http\Controllers\Api\MemberApiController;
use App\Http\Controllers\Api\PenerbitApiController;
use App\Models\Buku;
use App\Models\Fasilitas;
use App\Models\Meja;
use App\Models\Member;
use App\Models\Penerbit;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::get('/ringkasan', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'Ringkasan data perpustakaan digital berhasil diambil.',
            'data' => [
                'penerbit' => Penerbit::count(),
                'fasilitas' => Fasilitas::count(),
                'meja' => Meja::count(),
                'buku' => Buku::count(),
                'members' => Member::count(),
            ],
        ]);
    })->name('ringkasan');

    Route::apiResource('penerbit', PenerbitApiController::class);
    Route::apiResource('fasilitas', FasilitasApiController::class)
        ->parameters(['fasilitas' => 'fasilitas']);
    Route::apiResource('area', MejaApiController::class)
        ->parameters(['area' => 'meja']);
    Route::apiResource('buku', BukuApiController::class);
    Route::apiResource('members', MemberApiController::class);
});

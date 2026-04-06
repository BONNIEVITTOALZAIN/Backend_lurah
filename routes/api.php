<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LembagaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// PUBLIC — dengan login throttle (maks 5x gagal/menit per IP+username)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['login.throttle', 'throttle:10,1']);


// PROTECTED
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    Route::get('/surat-masuk', [SuratMasukController::class, 'index']);
    Route::get('/surat-masuk/{id}', [SuratMasukController::class, 'show']);
    Route::get('/surat-keluar', [SuratKeluarController::class, 'index']);
    Route::get('/surat-keluar/{id}', [SuratKeluarController::class, 'show']);
    Route::get('/jabatan', [JabatanController::class, 'index']);
    Route::get('/jabatan/{id}', [JabatanController::class, 'show']);
    Route::get('/lembaga', [LembagaController::class, 'index']);
    Route::get('/lembaga/{id}', [LembagaController::class, 'show']);
    Route::get('/roles', [RoleController::class, 'index']);


    // preview & download file — throttle khusus agar tidak di-flood
    Route::get('/surat-masuk/{id}/preview', [SuratMasukController::class, 'preview'])->middleware('throttle:60,1');
    Route::get('/surat-masuk/{id}/download', [SuratMasukController::class, 'downloadFile'])->middleware('throttle:60,1');

    // upload file — throttle ketat (30 req/menit) untuk mencegah flood upload
    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])->middleware('throttle:30,1');

    Route::get('/surat-keluar/{id}/download', [SuratKeluarController::class, 'downloadFile'])->middleware('throttle:60,1');
    Route::get('/surat-keluar/{id}/preview', [SuratKeluarController::class, 'preview'])->middleware('throttle:60,1');
    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])->middleware('throttle:30,1');

    Route::middleware('Role:Admin')->group(function () {

        // USER MANAGEMENT
        Route::post('/users', [UserController::class, 'createUser']);
        Route::post('/users/{id}', [UserController::class, 'updateUser']);
        Route::delete('/users/{id}', [UserController::class, 'deleteUser']);


        // ACTIVITY LOGS
        Route::delete('/activity-logs/clear', [ActivityLogController::class, 'clearLogs']);

        // SURAT MASUK MANAGEMENT

        Route::post('/surat-masuk/{id}', [SuratMasukController::class, 'update']);
        Route::delete('/surat-masuk/{id}', [SuratMasukController::class, 'destroy']);

        // SURAT KELUAR MANAGEMENT

        Route::post('/surat-keluar/{id}', [SuratKeluarController::class, 'update']);
        Route::delete('/surat-keluar/{id}', [SuratKeluarController::class, 'destroy']);

        // JABATAN MANAGEMENT
        Route::post('/jabatan', [JabatanController::class, 'store']);
        Route::post('/jabatan/{id}', [JabatanController::class, 'update']);
        Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy']);



        // LEMBAGA MANAGEMENT
        Route::post('/lembaga', [LembagaController::class, 'store']);
        Route::post('/lembaga/{id}', [LembagaController::class, 'update']);
        Route::delete('/lembaga/{id}', [LembagaController::class, 'destroy']);


        // ROLE MANAGEMENT
        Route::post('/roles', [RoleController::class, 'store']);
        Route::post('/roles/{id}', [RoleController::class, 'update']);
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
    });
});

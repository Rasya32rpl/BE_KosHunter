<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\KosFasilityController;
use App\Http\Controllers\KosImageController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewOwnerController;
use App\Http\Controllers\NotaController;

Route::group(['middleware' => ['auth:api']], function () {
    Route::get('/nota/{bookingId}', [NotaController::class, 'show']);
});


// Rute public untuk read kos & fasilitas
Route::get('/kos', [KosController::class, 'index']);
Route::get('/kos/{id}', [KosController::class, 'show']);
Route::get('/kos/{kosId}/fasilities', [KosFasilityController::class, 'getFasilitiesByKos']); // ✅ Public access
Route::get('/kos/{kosId}/images', [KosImageController::class, 'getImagesByKos']); // ✅ Get semua gambar kos

// Public: ambil semua review untuk sebuah kos (dilengkapi balasan owner jika ada)
Route::get('/kos/{kosId}/reviews', [ReviewController::class, 'getReviewsByKos']);

// Rute protected untuk owner
Route::group(['middleware' => ['auth:api', 'role:owner']], function () {
    // CRUD Kos
    Route::post('/kos', [KosController::class, 'store']);
    Route::put('/kos/{id}', [KosController::class, 'update']);
    Route::delete('/kos/{id}', [KosController::class, 'destroy']);

    Route::get('/owner/kos/images', [KosImageController::class, 'getOwnerKosImages']); // ✅ Owner only

    // 🔹 GET Kos milik owner
    Route::get('/owner/kos', [KosController::class, 'getOwnerKos']);
    Route::get('/owner/kos/{id}', [KosController::class, 'getOwnerKosById']);

    // 🔹 GET Fasilitas milik owner berdasarkan id kos
    Route::get('/owner/kos/{kosId}/fasilities', [KosFasilityController::class, 'getOwnerFasilities']); // ✅ Owner only

    // Fasilitas & Gambar CRUD
    Route::post('/kos/{kosId}/fasilities', [KosFasilityController::class, 'store']);
    Route::put('/kos/{kosId}/fasilities', [KosFasilityController::class, 'update']);
    Route::put('/kos/{kosId}/fasilities/{fasilityId}', [KosFasilityController::class, 'updateSingle']);
    Route::delete('/kos/{kosId}/fasilities/{fasilityId}', [KosFasilityController::class, 'destroy']);

    Route::post('/kos/{kosId}/images', [KosImageController::class, 'store']);
    Route::put('/kos/{kosId}/images/{imageId}', [KosImageController::class, 'update']); // ✅ Update 1 gambar
    Route::delete('/kos/{kosId}/images/{imageId}', [KosImageController::class, 'destroy']);

    // Update status books oleh owner
    Route::put('/books/{bookId}', [BookController::class, 'update']);

    Route::post('/reviews/{reviewId}/reply', [ReviewOwnerController::class, 'store']);
    Route::get('/owner/replies', [ReviewOwnerController::class, 'getMyReplies']);
    Route::get('/owner/replies/{id}', [ReviewOwnerController::class, 'show']);
    Route::put('/owner/replies/{id}', [ReviewOwnerController::class, 'update']);
    Route::delete('/owner/replies/{id}', [ReviewOwnerController::class, 'destroy']);
});

// GET Books untuk society
Route::get('/books', [BookController::class, 'getSocietyBooks']);
Route::get('/books/{kosId}', [BookController::class, 'getSocietyBooksByKos']);

// GET Books untuk owner
Route::get('/owner/books', [BookController::class, 'getOwnerBooks']);
Route::get('/owner/books/{bookId}', [BookController::class, 'getOwnerBookById']);

// Rute protected untuk society
Route::group(['middleware' => ['auth:api', 'role:society']], function () {
    Route::post('/kos/{kosId}/books', [BookController::class, 'store']); 
    Route::delete('/books/{bookId}', [BookController::class, 'destroy']);
    Route::post('/kos/{kosId}/reviews', [ReviewController::class, 'store']);
    Route::get('/reviews', [ReviewController::class, 'getMyReviews']);
    Route::get('/reviews/{id}', [ReviewController::class, 'show']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
});




// Auth
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
Route::get('/user', [AuthController::class, 'getUser'])->middleware('auth:api');

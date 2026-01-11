<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProjekController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// about
Route::get('/about', [AboutController::class, 'getabout']);
Route::get('/about/create', [AboutController::class, 'create']);
Route::post('/about', [AboutController::class, 'store']);
Route::get('/about/{id}',[AboutController::class,'show']);
Route::get('/about/{id}/edit',[AboutController::class,'edit']);
Route::put('/about/{id}',[AboutController::class,'update']);
Route::delete('/about/{id}',[AboutController::class,'destroy']);

// SERVICE
Route::get('/service', [ServiceController::class, 'getService']); // READ
Route::get('/service/create', [ServiceController::class, 'create']); // menampilakan halaman form data
Route::post('/service', [ServiceController::class, 'store']); // CREATE
Route::get('/service/{id}',[ServiceController::class,'show']);//detail
Route::get('/service/{id}/edit',[ServiceController::class,'edit']);//edit
Route::put('/service/{id}',[ServiceController::class,'update']);//update
Route::delete('/service/{id}',[ServiceController::class,'destroy']);//hapus

// blog
Route::get('/blog', [BlogController::class, 'getblog']);
Route::get('/blog/create', [BlogController::class, 'create']);
Route::post('/blog', [BlogController::class, 'store']);
Route::get('/blog/{id}',[BlogController::class,'show']);
Route::get('/blog/{id}/edit',[BlogController::class,'edit']);
Route::put('/blog/{id}',[BlogController::class,'update']);
Route::delete('/blog/{id}',[BlogController::class,'destroy']);

// resume
Route::get('/resume', [ResumeController::class, 'getresume']);
Route::get('/resume/create', [ResumeController::class, 'create']);
Route::post('/resume', [ResumeController::class, 'store']);
Route::get('/resume/{id}',[ResumeController::class,'show']);
Route::get('/resume/{id}/edit',[ResumeController::class,'edit']);
Route::put('/resume/{id}',[ResumeController::class,'update']);
Route::delete('/resume/{id}',[ResumeController::class,'destroy']);

// skill
Route::get('/skill', [SkillController::class, 'getskill']);
Route::get('/skill/create', [SkillController::class, 'create']);
Route::post('/skill', [SkillController::class, 'store']);
Route::get('/skill/{id}',[SkillController::class,'show']);
Route::get('/skill/{id}/edit',[SkillController::class,'edit']);
Route::put('/skill/{id}',[SkillController::class,'update']);
Route::delete('/skill/{id}',[SkillController::class,'destroy']);

// kontak
Route::get('/kontak', [KontakController::class, 'getkontak']);
Route::get('/kontak/create', [KontakController::class, 'create']);
Route::post('/kontak', [KontakController::class, 'store']);
Route::get('/kontak/{id}',[KontakController::class,'show']);
Route::get('/kontak/{id}/edit',[KontakController::class,'edit']);
Route::put('/kontak/{id}',[KontakController::class,'update']);
Route::delete('/kontak/{id}',[KontakController::class,'destroy']);

// projek
Route::get('/projek', [ProjekController::class, 'getprojek']);
Route::get('/projek/create', [ProjekController::class, 'create']);
Route::post('/projek', [ProjekController::class, 'store']);
Route::get('/projek/{id}',[ProjekController::class,'show']);
Route::get('/projek/{id}/edit',[ProjekController::class,'edit']);
Route::put('/projek/{id}',[ProjekController::class,'update']);
Route::delete('/projek/{id}',[ProjekController::class,'destroy']);

require __DIR__.'/auth.php';

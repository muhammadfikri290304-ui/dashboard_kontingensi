<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\BencanaController;
use App\Http\Controllers\AncamanController;
use App\Http\Controllers\WilayahTerdampakController;
use App\Http\Controllers\LogistikController;
use App\Http\Controllers\PetaRawanController;
use App\Http\Controllers\TitikEvakuasiController;
use App\Http\Controllers\SkenarioKejadianController;
use App\Http\Controllers\StrukturKomandoController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsumsiDampakController;
use App\Http\Controllers\FasilitasTerdampakController;
use App\Http\Controllers\AlbumPetaController;
use App\Http\Controllers\PoskoKomandoController;
use App\Http\Controllers\OperasiTanggapDaruratController;
use App\Http\Controllers\JaringanKomunikasiController;
use App\Http\Controllers\GunungMarapiController;
use App\Http\Controllers\EwsController;
use App\Http\Controllers\PetaController;

use App\Http\Controllers\AdminDashboardController;

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');

// Dashboard
Route::get('/dashboard-tsunami', [DashboardController::class, 'index'])->name('dashboard.tsunami');

Route::get('/dashboard-gunung-marapi/{ancaman_id?}', [GunungMarapiController::class, 'index'])
    ->name('dashboard.gunung_marapi');

// Resource Routes
Route::resource('bencana', BencanaController::class);
Route::resource('ancaman', AncamanController::class);
Route::resource('asumsi-dampak', AsumsiDampakController::class);
Route::resource('fasilitas-terdampak', FasilitasTerdampakController::class);
Route::resource('skenario-kejadian', SkenarioKejadianController::class);
Route::resource('wilayah-terdampak', WilayahTerdampakController::class);
Route::resource('peta-rawan', PetaRawanController::class);
Route::resource('titik-evakuasi', TitikEvakuasiController::class);
Route::resource('posko-komando', PoskoKomandoController::class);
Route::get('/posko-komando/{ancaman_id}/peta', [PoskoKomandoController::class, 'show'])
    ->name('posko-komando.show');
Route::resource('struktur-komando', StrukturKomandoController::class);
Route::resource('operasi', OperasiTanggapDaruratController::class);
Route::resource('logistik', LogistikController::class);
Route::resource('jaringan_komunikasi', JaringanKomunikasiController::class);
Route::get('/peta-rawan/{id}/show', [PetaRawanController::class, 'show'])
    ->name('peta-rawan.show');
    Route::resource('album-peta', AlbumPetaController::class);
    Route::resource('ews', EwsController::class);

// Routes dengan parameter ancaman_id
Route::prefix('ancaman/{ancaman_id}')->group(function () {

    // Titik Evakuasi
    Route::get('titik-evakuasi', [TitikEvakuasiController::class, 'index'])->name('titik-evakuasi.index');
    Route::get('titik-evakuasi/create', [TitikEvakuasiController::class, 'create'])->name('titik-evakuasi.create');
    Route::post('titik-evakuasi', [TitikEvakuasiController::class, 'store'])->name('titik-evakuasi.store');
    Route::get('titik-evakuasi/{id}', [TitikEvakuasiController::class, 'show'])->name('titik-evakuasi.show');
    Route::get('titik-evakuasi/{id}/edit', [TitikEvakuasiController::class, 'edit'])->name('titik-evakuasi.edit');
    Route::put('titik-evakuasi/{id}', [TitikEvakuasiController::class, 'update'])->name('titik-evakuasi.update');
    Route::delete('titik-evakuasi/{id}', [TitikEvakuasiController::class, 'destroy'])->name('titik-evakuasi.destroy');
    Route::get('titik-evakuasi/{id}', [TitikEvakuasiController::class, 'show'])
    ->name('titik-evakuasi.show');

    // Dokumen
    Route::get('dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::get('dokumen/create', [DokumenController::class, 'create'])->name('dokumen.create');
    Route::post('dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::get('dokumen/{id}', [DokumenController::class, 'show'])->name('dokumen.show');
    Route::get('dokumen/{id}/edit', [DokumenController::class, 'edit'])->name('dokumen.edit');
    Route::put('dokumen/{id}', [DokumenController::class, 'update'])->name('dokumen.update');
    Route::delete('dokumen/{id}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
});




Route::get('/struktur-komando/{ancaman_id}', [StrukturKomandoController::class, 'show'])
    ->name('struktur-komando.show');
Route::get('/operasi/{ancaman_id}', [OperasiTanggapDaruratController::class, 'show'])
    ->name('operasi.show');
Route::get('/jaringan-komunikasi/{ancaman_id}', [JaringanKomunikasiController::class, 'show'])
    ->name('jaringan_komunikasi.show');


Route::get('/peta/{ancaman_id}', [PetaController::class, 'index'])->name('peta.index');
Route::get('asumsi-dampak/{ancaman_id}', [AsumsiDampakController::class, 'show'])
    ->name('asumsi-dampak.show');

    Route::get('/operasi/{id}/detail', [OperasiTanggapDaruratController::class, 'showSingle'])
     ->name('operasi.show.single');

    Route::resource('album-peta', AlbumPetaController::class);

    Route::get('/logistik/{ancaman_id}', [LogistikController::class, 'show'])->name('logistik.show');

    use App\Http\Controllers\AuthController;

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboard (proteksi login)
Route::get('/dashboard', function () {
    return "Selamat datang di Dashboard";
})->middleware('auth');

use App\Http\Controllers\UserController;

Route::post('/users', [UserController::class, 'store']);

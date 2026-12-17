<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingEventController;
use App\Http\Controllers\LandingBeritaController;
use App\Http\Controllers\LandingPendaftaranController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KategoriLombaController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\NomorDadaController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\PeringkatController;
use App\Http\Controllers\RacepackController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\JerseyController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AmbassadorController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\RundownController;
use App\Http\Controllers\RuteController;
use App\Http\Controllers\StartFinishController;
use App\Http\Controllers\WaterStationController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.proses');
});

// Hanya untuk yang sudah login dan berole admin
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])->name('admin-dashboard');
    Route::resource('admin-events', EventController::class);
    Route::resource('admin-kategori', KategoriLombaController::class);
    Route::resource('admin-peserta', PesertaController::class);
    Route::resource('admin-pembayaran', PembayaranController::class)->except(['edit']);
    Route::get('admin-nomordada', [NomorDadaController::class, 'index'])->name('admin-nomordada.index');
    Route::get('admin-hasil', [HasilController::class, 'index'])->name('admin-hasil.index');
    Route::post('admin-hasil', [HasilController::class, 'store'])->name('admin-hasil.store');
    Route::delete('admin-hasil/{hasil}', [HasilController::class, 'destroy'])->name('admin-hasil.destroy');
    Route::get('admin-peringkat', [PeringkatController::class, 'index'])->name('admin-peringkat.index');
    Route::get('admin-peringkat-kategori', [PeringkatController::class, 'perKategori'])->name('admin-peringkat-kategori.index');
    Route::get('admin-racepack', [RacepackController::class, 'index'])->name('admin-racepack.index');
    Route::post('admin-racepack/{pendaftaran}/serahkan', [RacepackController::class, 'serahkan'])->name('admin-racepack.serahkan');
    Route::post('admin-racepack/{pendaftaran}/batalkan', [RacepackController::class, 'batalkan'])->name('admin-racepack.batalkan');
    Route::get('admin-checkin', [CheckinController::class, 'index'])->name('admin-checkin.index');
    Route::post('admin-checkin/scan', [CheckinController::class, 'scan'])->name('admin-checkin.scan');
    Route::post('admin-checkin/{pendaftaran}/masuk', [CheckinController::class, 'masuk'])->name('admin-checkin.masuk');
    Route::post('admin-checkin/{pendaftaran}/batalkan', [CheckinController::class, 'batalkan'])->name('admin-checkin.batalkan');
    Route::get('admin-jersey', [JerseyController::class, 'index'])->name('admin-jersey.index');
    Route::resource('admin-sponsor', SponsorController::class)->except(['show']);    
    Route::resource('admin-berita', BeritaController::class);
    Route::resource('admin-ambassador', AmbassadorController::class);
    Route::get('admin-rekap', [RekapController::class, 'index'])->name('admin-rekap.index');
    Route::get('admin-rekap-pendaftar', [RekapController::class, 'pendaftar'])->name('admin-rekap-pendaftar.index');
    Route::get('admin-rekap-pendapatan', [RekapController::class, 'pendapatan'])->name('admin-rekap-pendapatan.index');
    Route::get('admin-export', [ExportController::class, 'index'])->name('admin-export.index');
    Route::get('admin-export/{jenis}', [ExportController::class, 'unduh'])->name('admin-export.unduh');
    Route::resource('admin-rundown', RundownController::class)->except(['show']);
    Route::resource('admin-rute', RuteController::class)->except(['show']);
    Route::resource('admin-startfinish', StartFinishController::class)->except(['show']);
    Route::resource('admin-waterstation', WaterStationController::class)->except(['show']);
    Route::get('admin-pengaturan', [PengaturanController::class, 'index'])->name('admin-pengaturan.index');
    Route::put('admin-pengaturan', [PengaturanController::class, 'update'])->name('admin-pengaturan.update');
    Route::get('admin-dashboard', [DashboardController::class, 'index'])->name('admin-dashboard');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/event', [LandingEventController::class, 'index'])->name('Event');
Route::get('/event/{slug}', [LandingEventController::class, 'show'])->name('event.show');
Route::get('/berita', [LandingBeritaController::class, 'index'])->name('berita');
Route::get('/kontak', function () {return view('landing.kontak');})->name('kontak');
Route::get('/event/{slug}/daftar/{kategori}', [LandingPendaftaranController::class, 'create'])->name('daftar.create');
Route::post('/event/{slug}/daftar/{kategori}', [LandingPendaftaranController::class, 'store'])
    ->middleware('throttle:10,1')->name('daftar.store');
Route::get('/pendaftaran/{kode}', [LandingPendaftaranController::class, 'status'])->name('daftar.status');
Route::post('/pendaftaran/{kode}/bayar', [LandingPendaftaranController::class, 'bayar'])->name('daftar.bayar');
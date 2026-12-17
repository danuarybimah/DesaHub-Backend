<?php
use App\Http\Controllers\AdministrasiKependudukanController;
use App\Http\Controllers\PerizinanUsahaController;
use App\Http\Controllers\SuratKeteranganDesaController;
use App\Http\Controllers\TrackingLayananController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DirektoriController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PerangkatDesaController;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Direktori;
use App\Models\PerangkatDesa;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// auth controllers
use App\Http\Controllers\AuthController;

// admin controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BerkasController as AdminBerkasController;
use App\Http\Controllers\Admin\KependudukanController as AdminKependudukanController;
use App\Http\Controllers\Admin\SuratKeteranganController as AdminSuratKeteranganController;
use App\Http\Controllers\Admin\PerizinanUsahaController as AdminPerizinanUsahaController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\DirektoriController as AdminDirektoriController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;

// Beranda Utama
Route::get('/', function () {
    $beritaTerbaru = Berita::latest()->take(3)->get();
    $perangkatList = PerangkatDesa::all();
    // Pelindung: jika migrasi agenda belum dijalankan, beranda tetap tampil.
    $agendaTerdekat = Schema::hasTable('agendas') ? Agenda::mendatang()->take(3)->get() : collect();
    $direktoriTerbaru = Schema::hasTable('direktoris') ? Direktori::latest()->take(3)->get() : collect();
    $fotoPotensi = Schema::hasTable('direktoris') ? Direktori::whereNotNull('foto')->latest()->take(2)->get() : collect();
    return view('welcome', compact('beritaTerbaru', 'perangkatList', 'agendaTerdekat', 'direktoriTerbaru', 'fotoPotensi'));
})->name('home');

// Profil Desa kini berupa pop-up di beranda; alamat lama diarahkan ke sana.
Route::get('/profil-desa', function () {
    return redirect()->route('home')->with('buka', 'profil');
})->name('profil');

Route::get('/profil', function () {
    return redirect()->route('profil');
});

Route::get('/profile', function () {
    return redirect()->route('profil');
});

// Layanan Administrasi Kependudukan
// (pengiriman formulir dibatasi 10x per menit per IP untuk mencegah spam)
Route::get('/administrasi-kependudukan', [AdministrasiKependudukanController::class, 'index'])
    ->name('layanan.kependudukan');
Route::post('/administrasi-kependudukan', [AdministrasiKependudukanController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('layanan.kependudukan.store');

// Layanan Surat Keterangan Desa
Route::get('/surat-keterangan-desa', [SuratKeteranganDesaController::class, 'index'])
    ->name('layanan.surat-keterangan');
Route::post('/surat-keterangan-desa', [SuratKeteranganDesaController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('layanan.surat-keterangan.store');

// Layanan Perizinan Usaha
Route::get('/perizinan-usaha', [PerizinanUsahaController::class, 'index'])
    ->name('layanan.perizinan-usaha');
Route::post('/perizinan-usaha', [PerizinanUsahaController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('layanan.perizinan-usaha.store');

// Pusat Cek Status (hanya dengan nomor registrasi, dibatasi 30x per menit)
Route::get('/status-permohonan', [TrackingLayananController::class, 'index'])
    ->middleware('throttle:30,1')
    ->name('layanan.tracking');

// Agenda
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{id}', [AgendaController::class, 'show'])->whereNumber('id')->name('agenda.show');

// Pengaduan Warga (anonim). Pengiriman dibatasi 3x per 10 menit per IP; cek status 20x per menit.
Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])
    ->middleware('throttle:3,10')
    ->name('pengaduan.store');
Route::get('/pengaduan/status', [PengaduanController::class, 'status'])
    ->middleware('throttle:20,1')
    ->name('pengaduan.status');

// Direktori UMKM dan Wisata
Route::get('/direktori', [DirektoriController::class, 'index'])->name('direktori.index');
Route::get('/direktori/{id}', [DirektoriController::class, 'show'])->whereNumber('id')->name('direktori.show');

// Berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->whereNumber('id')->name('berita.show');

// Login berupa pop-up di beranda. /login diarahkan ke beranda (membuka pop-up).
// Batas percobaan per email+IP ada di AuthController; batas kasar per IP di sini.
// Sengaja TIDAK memakai middleware 'guest', agar admin yang masih login tetap
// dapat membuka halaman login dan masuk kembali (misalnya ganti akun) tanpa logout manual.
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:30,1')
    ->name('login.post');

// Admin Routes (semua di bawah login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::prefix('admin')->name('admin.')->group(function () {

        // Dasbor
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Berkas unggahan warga (hanya admin)
        Route::get('/berkas/{jenis}/{id}', [AdminBerkasController::class, 'show'])
            ->whereNumber('id')
            ->name('berkas');

        // Manajemen Administrasi Kependudukan
        Route::get('/kependudukan', [AdminKependudukanController::class, 'index'])->name('kependudukan.index');
        Route::post('/kependudukan/{id}/status', [AdminKependudukanController::class, 'updateStatus'])->name('kependudukan.status');

        // Manajemen Surat Keterangan
        Route::get('/surat-keterangan', [AdminSuratKeteranganController::class, 'index'])->name('surat-keterangan.index');
        Route::post('/surat-keterangan/{id}/status', [AdminSuratKeteranganController::class, 'updateStatus'])->name('surat-keterangan.status');

        // Manajemen Perizinan Usaha
        Route::get('/perizinan-usaha', [AdminPerizinanUsahaController::class, 'index'])->name('perizinan-usaha.index');
        Route::post('/perizinan-usaha/{id}/status', [AdminPerizinanUsahaController::class, 'updateStatus'])->name('perizinan-usaha.status');

        // Manajemen Berita
        Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
        Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{id}/edit', [AdminBeritaController::class, 'edit'])->whereNumber('id')->name('berita.edit');
        Route::put('/berita/{id}', [AdminBeritaController::class, 'update'])->whereNumber('id')->name('berita.update');
        Route::delete('/berita/{id}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');

        // Manajemen Agenda
        Route::get('/agenda', [AdminAgendaController::class, 'index'])->name('agenda.index');
        Route::post('/agenda', [AdminAgendaController::class, 'store'])->name('agenda.store');
        Route::get('/agenda/{id}/edit', [AdminAgendaController::class, 'edit'])->whereNumber('id')->name('agenda.edit');
        Route::put('/agenda/{id}', [AdminAgendaController::class, 'update'])->whereNumber('id')->name('agenda.update');
        Route::delete('/agenda/{id}', [AdminAgendaController::class, 'destroy'])->whereNumber('id')->name('agenda.destroy');

        // Manajemen Direktori UMKM dan Wisata
        Route::get('/direktori', [AdminDirektoriController::class, 'index'])->name('direktori.index');
        Route::post('/direktori', [AdminDirektoriController::class, 'store'])->name('direktori.store');
        Route::get('/direktori/{id}/edit', [AdminDirektoriController::class, 'edit'])->whereNumber('id')->name('direktori.edit');
        Route::put('/direktori/{id}', [AdminDirektoriController::class, 'update'])->whereNumber('id')->name('direktori.update');
        Route::delete('/direktori/{id}', [AdminDirektoriController::class, 'destroy'])->whereNumber('id')->name('direktori.destroy');

        // Manajemen Pengaduan Warga
        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{id}', [AdminPengaduanController::class, 'show'])->whereNumber('id')->name('pengaduan.show');
        Route::put('/pengaduan/{id}', [AdminPengaduanController::class, 'update'])->whereNumber('id')->name('pengaduan.update');
        Route::delete('/pengaduan/{id}', [AdminPengaduanController::class, 'destroy'])->whereNumber('id')->name('pengaduan.destroy');

        // Kelola Perangkat Desa (sebelumnya berada di luar login)
        Route::get('/perangkat', [PerangkatDesaController::class, 'index'])->name('perangkat.index');
        Route::get('/perangkat/create', [PerangkatDesaController::class, 'create'])->name('perangkat.create');
        Route::post('/perangkat', [PerangkatDesaController::class, 'store'])->name('perangkat.store');
        Route::get('/perangkat/{id}/edit', [PerangkatDesaController::class, 'edit'])->name('perangkat.edit');
        Route::put('/perangkat/{id}', [PerangkatDesaController::class, 'update'])->name('perangkat.update');
        Route::delete('/perangkat/{id}', [PerangkatDesaController::class, 'destroy'])->name('perangkat.destroy');

    });
});

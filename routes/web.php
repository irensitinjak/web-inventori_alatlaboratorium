<?php

use Illuminate\Support\Facades\Route;

// ====================================================
// 1. IMPORT CONTROLLERS
// ====================================================
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanKerusakanController;

// ====================================================
// 2. IMPORT MODELS (Wajib untuk Logika Dashboard)
// ====================================================
use App\Models\Item;
use App\Models\User;
use App\Models\Peminjaman;

// ====================================================
// 3. IMPORT AUTH CONTROLLERS (Breeze/Default)
// ====================================================
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan -> Arahkan ke Login
Route::get('/', function () {
    return view('auth.login'); 
});

// ====================================================
// GROUP: TAMU (Belum Login)
// ====================================================
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// ====================================================
// GROUP: MEMBER (Sudah Login: Admin & Mahasiswa)
// ====================================================
Route::middleware('auth')->group(function () {

    // --- A. DASHBOARD (LOGIC PEMISAH ADMIN & USER) ---
    Route::get('/dashboard', function () {
        
        // FIX ERROR DI SINI:
        // Komentar di bawah ini memberitahu VS Code bahwa $user adalah Model User
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // 1. Ambil Data Umum (Stok Barang)
        $total_alat   = Item::sum('jumlah');
        // Handle kondisi 'baik' (kecil) atau 'Baik' (kapital)
        $kondisi_baik = Item::where('kondisi', 'baik')->orWhere('kondisi', 'Baik')->sum('jumlah');

        // 2. Cek Role User
        if ($user->role === 'admin') {
            
            // --- LOGIKA KHUSUS ADMIN ---
            $user_count    = User::count();
            
            // Cek notifikasi pending (gunakan try-catch biar aman jika tabel kosong)
            $pending_count = 0;
            try {
                $pending_count = Peminjaman::where('status', 'menunggu')->count();
            } catch (\Exception $e) {
                $pending_count = 0;
            }

            // Load View Admin
            return view('admin_dashboard', compact('total_alat', 'kondisi_baik', 'user_count', 'pending_count'));

        } else {
            
            // --- LOGIKA KHUSUS MAHASISWA ---
            // Load View User
            return view('user_dashboard', compact('total_alat', 'kondisi_baik'));
        }
    })->name('dashboard');


    // --- B. INVENTARIS (BARANG) ---
    Route::get('/items/laporan', [ItemController::class, 'laporan'])->name('items.laporan');
    Route::resource('items', ItemController::class);


    // --- C. PEMINJAMAN (MAHASISWA & ADMIN) ---
    
    // 1. Form Pinjam (Klik tombol Pinjam di daftar barang)
    Route::get('/pinjam/{item_id}', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    
    // 2. Proses Simpan (Klik tombol Ajukan)
    Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    
    // 3. Lihat Riwayat
    Route::get('/riwayat-peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');

    // 4. Admin Approval
    Route::get('/admin/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('admin.peminjaman');
    Route::patch('/admin/peminjaman/{id}', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');

    // 5. FITUR PENGEMBALIAN BARANG (New Feature)
    Route::patch('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');


    // --- D. LAPORAN KERUSAKAN (FITUR BARU) ---
    
    // 1. Daftar Laporan
    Route::get('/laporan', [LaporanKerusakanController::class, 'index'])->name('laporan.index');
    
    // 2. Form Lapor (Klik tombol lapor di inventaris)
    Route::get('/laporan/buat/{item_id}', [LaporanKerusakanController::class, 'create'])->name('laporan.create');
    
    // 3. Simpan Laporan
    Route::post('/laporan', [LaporanKerusakanController::class, 'store'])->name('laporan.store');
    
    // 4. Update Status Laporan (Admin)
    Route::patch('/laporan/{id}', [LaporanKerusakanController::class, 'update'])->name('laporan.update');


    // --- E. PROFILE & SYSTEM ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Verifikasi Email & Password
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
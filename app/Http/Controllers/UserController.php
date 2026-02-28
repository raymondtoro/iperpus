<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use App\Models\InfoPerpustakaan;

class UserController extends Controller
{
    /**
     * Halaman Home User
     */
    public function home()
    {
        $user = Auth::user();

        // Update status peminjaman yang melewati deadline pengambilan
        $peminjamanTertunda = Peminjaman::where('user_id', $user->id)
            ->where('status_peminjaman', 'menunggu_konfirmasi')
            ->get();
        
        foreach ($peminjamanTertunda as $peminjaman) {
            $durasi = $peminjaman->getDurasi();
            $deadlineDays = $durasi <= 5 ? 1 : 2;
            $deadlinePickDate = \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->addDays($deadlineDays);
            
            if (\Carbon\Carbon::now()->gt($deadlinePickDate)) {
                $peminjaman->update(['status_peminjaman' => 'gagal_pengambilan']);
            }
        }

        // Hitung buku yang sedang dipinjam
        $borrowedCount = Peminjaman::where('user_id', $user->id)
            ->where('status_peminjaman', 'dipinjam')
            ->count();

        // Hitung peminjaman yang gagal pengambilan (untuk notifikasi)
        $gagalPengambilanCount = Peminjaman::where('user_id', $user->id)
            ->where('status_peminjaman', 'gagal_pengambilan')
            ->count();

        // Hitung peminjaman dengan denda
        $dendaCount = Peminjaman::where('user_id', $user->id)
            ->where('denda', '>', 0)
            ->count();

        // Total notifikasi
        $totalNotifikasiCount = $gagalPengambilanCount + $dendaCount;

        // Rekomendasi buku populer dari admin (3 buku pertama yang di-mark populer)
        $rekomendasiBuku = Buku::with('kategori')
            ->where('is_populer', true)
            ->limit(3)
            ->get();

        // Info perpustakaan
        $infoPerpus = InfoPerpustakaan::first() ?? new InfoPerpustakaan([
            'lokasi' => 'Perpustakaan IPerpus',
            'jam_operasional' => 'Senin-Kamis : 08.00-17.00 | Jumat-Minggu : Tutup'
        ]);

        return view('user.home', compact('borrowedCount', 'totalNotifikasiCount', 'rekomendasiBuku', 'infoPerpus'));
    }

    /**
     * Halaman daftar buku yang dipinjam user
     */
    public function bukuDipinjam(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['buku.kategori'])
            ->where('user_id', $user->id);

        // Set default status jika tidak ada
        $status = $request->status ?? 'menunggu_konfirmasi';
        if ($status !== '') {
            $query->where('status_peminjaman', $status);
        }

        // Search berdasarkan judul buku jika ada
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $borrowedBooks = $query->orderBy('tanggal_peminjaman', 'desc')->get();

        $currentStatus = $status;
        $searchQuery = $request->query('search', '');
        return view('buku.buku-dipinjam', compact('borrowedBooks', 'searchQuery', 'currentStatus'));
    }

    /**
     * Halaman profil user
     */
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * Halaman edit profil user
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('user.profile-edit', compact('user'));
    }

    /**
     * Update profil user
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $validated = $request->validate([
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'nama_lengkap' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle hapus foto
        if ($request->has('delete_photo') && $request->delete_photo == '1') {
            if ($user->foto_profil) {
                // Hapus dari public
                @unlink(public_path('storage/profile/' . $user->foto_profil));
                // Hapus dari storage
                Storage::disk('public')->delete('profile/' . $user->foto_profil);
                $user->foto_profil = null;
            }
        }

        // Handle upload foto profil
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            
            // Validasi file
            if (!$file->isValid()) {
                return back()->withErrors(['foto_profil' => 'File upload gagal']);
            }
            
            // Hapus foto lama jika ada
            if ($user->foto_profil) {
                $oldPath = public_path('storage/profile/' . $user->foto_profil);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            // Generate filename dengan user ID untuk konsistensi
            $extension = $file->getClientOriginalExtension();
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $extension;
            
            // Simpan langsung ke public/storage/profile
            try {
                $destinationPath = public_path('storage/profile');
                if (!is_dir($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $validated['foto_profil'] = $filename;
            } catch (\Exception $e) {
                return back()->withErrors(['foto_profil' => 'Gagal menyimpan foto: ' . $e->getMessage()]);
            }
        }

        // Update data user
        $user->update($validated);
        
        // Refresh user untuk mendapatkan data terbaru
        $user->refresh();

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Halaman Notifikasi User
     */
    public function notifikasi()
    {
        $user = Auth::user();

        // Update status peminjaman yang melewati deadline pengambilan
        $peminjamanTertunda = Peminjaman::where('user_id', $user->id)
            ->where('status_peminjaman', 'menunggu_konfirmasi')
            ->get();
        
        foreach ($peminjamanTertunda as $peminjaman) {
            $durasi = $peminjaman->getDurasi();
            $deadlineDays = $durasi <= 5 ? 1 : 2;
            $deadlinePickDate = \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->addDays($deadlineDays);
            
            if (\Carbon\Carbon::now()->gt($deadlinePickDate)) {
                $peminjaman->update(['status_peminjaman' => 'gagal_pengambilan']);
            }
        }

        // Ambil notifikasi terkait peminjaman user
        // Prioritaskan gagal_pengambilan dan denda di atas yang lain
        $notifikasi = Peminjaman::with(['buku.kategori'])
            ->where('user_id', $user->id)
            ->where(function($q) {
                $q->where('status_peminjaman', 'gagal_pengambilan')
                  ->orWhere(function($q2) {
                      $q2->where('denda', '>', 0)
                         ->where('notifikasi_denda_sent', true);
                  })
                  ->orWhere('status_peminjaman', 'menunggu_konfirmasi')
                  ->orWhere('status_peminjaman', 'dipinjam')
                  ->orWhere('status_peminjaman', 'terlambat')
                  ->orWhere('status_peminjaman', 'dikembalikan');
            })
            ->orderByRaw("FIELD(status_peminjaman, 'gagal_pengambilan') DESC")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.notifikasi', compact('notifikasi'));
    }

    /**
     * Admin - Manajemen Akun (Petugas & User)
     */
    public function adminManajemenAkun(Request $request)
    {
        $tabAktif = $request->query('tab', 'petugas');

        if ($tabAktif === 'petugas') {
            $accounts = User::where('role', 'petugas')->orderBy('created_at', 'desc')->paginate(15);
        } else {
            $accounts = User::where('role', 'peminjam')->orderBy('created_at', 'desc')->paginate(15);
        }

        return view('admin.manajemen_akun.index', compact('accounts', 'tabAktif'));
    }

    /**
     * Admin - Delete User Akun
     */
    public function deleteUserAkun($id)
    {
        $user = User::findOrFail($id);
        
        // Delete user profile photo if exists
        if ($user->foto_profil && Storage::disk('public')->exists('profil/' . $user->foto_profil)) {
            Storage::disk('public')->delete('profil/' . $user->foto_profil);
        }

        // Delete user
        $user->delete();

        return redirect()->back()->with('success', 'Akun berhasil dihapus');
    }

    /**
     * Admin - Edit Petugas Form
     */
    public function editPetugasForm($id)
    {
        $petugas = User::where('id', $id)->where('role', 'petugas')->firstOrFail();
        return view('admin.edit-petugas', compact('petugas'));
    }

    /**
     * Admin - Update Petugas
     */
    public function updatePetugas(Request $request, $id)
    {
        $petugas = User::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:petugas,peminjam',
            'alamat' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Only update password if provided
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $petugas->update($validated);

        return redirect()->route('admin.manajemen.akun', ['tab' => 'petugas'])->with('success', 'Akun berhasil diperbarui');
    }

    /**
     * Admin - Create Petugas Form
     */
    public function createPetugasForm()
    {
        return view('admin.create-petugas');
    }

    /**
     * Admin - Store Petugas
     */
    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:petugas,peminjam',
            'alamat' => 'nullable|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['username'] = strtolower(str_replace(' ', '', $validated['nama_lengkap'])) . random_int(1000, 9999);

        User::create($validated);

        return redirect()->route('admin.manajemen.akun', ['tab' => 'petugas'])->with('success', 'Akun berhasil dibuat');
    }
}

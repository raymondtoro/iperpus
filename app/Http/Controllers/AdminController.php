<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\InfoPerpustakaan;
use App\Models\Buku;
use App\Models\Aktivitas;

class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        // Hitung jumlah user berdasarkan role
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalPeminjam = User::where('role', 'peminjam')->count();
        
        // Hitung total buku
        $totalBuku = Buku::count();
        
        // Hitung peminjaman aktif
        $peminjamanAktif = \App\Models\Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        
        // Ambil info perpustakaan
        $infoPerpus = InfoPerpustakaan::first() ?? new InfoPerpustakaan([
            'lokasi' => 'Perpustakaan IPerpus',
            'jam_operasional' => 'Senin-Kamis : 08.00-17.00 | Jumat-Minggu : Tutup'
        ]);

        // Ambil aktivitas terbaru (5 item)
        $aktivitas = Aktivitas::with('user')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact('totalAdmin', 'totalPetugas', 'totalPeminjam', 'totalBuku', 'peminjamanAktif', 'infoPerpus', 'aktivitas'));
    }

    /**
     * Update Info Perpustakaan
     */
    public function updateInfoPerpustakaan(Request $request)
    {
        $validated = $request->validate([
            'lokasi' => 'required|string|max:255',
            'jam_operasional' => 'required|string|max:500',
        ]);

        $infoPerpus = InfoPerpustakaan::first();
        
        if ($infoPerpus) {
            $infoPerpus->update($validated);
        } else {
            InfoPerpustakaan::create($validated);
        }

        return back()->with('success', 'Info perpustakaan berhasil diperbarui!');
    }

    /**
     * Admin Profile Page
     */
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    /**
     * Edit Profile Page
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('admin.edit-profile', compact('user'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $data = $request->only(['nama_lengkap', 'username', 'email', 'no_hp', 'alamat']);

        // Validate if changing email or username
        if ($request->email && $request->email != $user->email) {
            $request->validate(['email' => 'required|email|unique:users,email,' . $user->id]);
        }
        if ($request->username && $request->username != $user->username) {
            $request->validate(['username' => 'required|unique:users,username,' . $user->id]);
        }

        // Handle profile photo upload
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
            
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            try {
                $destinationPath = public_path('storage/profile');
                if (!is_dir($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data['foto_profil'] = $filename;
            } catch (\Exception $e) {
                return back()->withErrors(['foto_profil' => 'Gagal menyimpan foto: ' . $e->getMessage()]);
            }
        }

        $user->update($data);
        $user->refresh();
        
        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Change Password Form
     */
    public function changePasswordForm()
    {
        $user = auth()->user();
        return view('admin.change-password', compact('user'));
    }

    /**
     * Update Password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        // Check if old password is correct
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return redirect()->route('admin.profile')->with('success', 'Password berhasil diubah!');
    }

    /**
     * Delete Profile Photo (not the account)
     */
    public function deleteProfile(Request $request)
    {
        $user = auth()->user();
        // Only delete the photo, not the user account
        $user->update(['foto_profil' => null]);
        return redirect()->route('admin.profile')->with('success', 'Foto profil berhasil dihapus!');
    }

    public function laporan()
    {
        // Get statistics for the report
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'peminjam')->count();
        $totalPeminjaman = \App\Models\Peminjaman::count();
        $peminjamanAktif = \App\Models\Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $peminjamanDikembalikan = \App\Models\Peminjaman::where('status_peminjaman', 'dikembalikan')->count();
        $totalDenda = \App\Models\Peminjaman::where('denda', '>', 0)->sum('denda');
        
        // Get recent peminjaman data
        $peminjamanTerbaru = \App\Models\Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.laporan', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'peminjamanAktif',
            'peminjamanDikembalikan',
            'totalDenda',
            'peminjamanTerbaru'
        ));
    }

    public function laporanPdf()
    {
        // Get statistics for the report
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'peminjam')->count();
        $totalPeminjaman = \App\Models\Peminjaman::count();
        $peminjamanAktif = \App\Models\Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $peminjamanDikembalikan = \App\Models\Peminjaman::where('status_peminjaman', 'dikembalikan')->count();
        $totalDenda = \App\Models\Peminjaman::where('denda', '>', 0)->sum('denda');
        
        // Get recent peminjaman data
        $peminjamanTerbaru = \App\Models\Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $pdf = \PDF::loadView('admin.laporan-pdf', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'peminjamanAktif',
            'peminjamanDikembalikan',
            'totalDenda',
            'peminjamanTerbaru'
        ));
        
        return $pdf->download('laporan-perpustakaan-' . date('Y-m-d') . '.pdf');
    }

    public function index()
    {
        return view('admin.dashboard');
    }

    /**
     * Admin Ulasan Index
     */
    public function ulasanIndex(Request $request)
    {
        // Ambil semua ulasan dengan relasi buku dan kategori
        $query = \App\Models\Ulasan::with(['buku', 'buku.kategori'])
            ->orderBy('tanggal', 'desc');
        
        // Filter berdasarkan kategori jika ada
        $kategoriFilter = $request->query('kategori', '');
        if ($kategoriFilter !== '') {
            $query->whereHas('buku.kategori', function($q) use ($kategoriFilter) {
                $q->where('id', $kategoriFilter);
            });
        }
        
        $ulasanList = $query->get();
        
        // Ambil semua kategori untuk button filter
        $kategoris = \App\Models\Kategori::orderBy('nama_kategori', 'asc')->get();
        
        return view('admin.ulasan', compact('ulasanList', 'kategoris', 'kategoriFilter'));
    }

    /**
     * Delete Ulasan
     */
    public function ulasanDestroy($id)
    {
        $ulasan = \App\Models\Ulasan::findOrFail($id);
        $ulasan->delete();
        
        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}

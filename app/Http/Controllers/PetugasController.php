<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Denda;
use App\Models\User;
use App\Models\Aktivitas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PetugasController extends Controller
{
    // Dashboard Petugas
    public function dashboard()
    {
        $now = Carbon::now();
        $today = $now->toDateString();

        // Peminjaman hari ini
        $peminjamanHariIni = Peminjaman::whereDate('tanggal_peminjaman', $today)->count();

        // Pengembalian hari ini
        $pengembalianHariIni = Peminjaman::whereDate('tanggal_pengembalian', $today)
                                         ->where('status_peminjaman', 'dikembalikan')
                                         ->count();

        // Terlambat
        $terlambat = Peminjaman::where('tanggal_pengembalian', '<', $today)
                               ->where('status_peminjaman', 'dipinjam')
                               ->count();

        // Menunggu konfirmasi/verifikasi
        $menungguVerifikasi = Peminjaman::where('status_peminjaman', 'menunggu_konfirmasi')->count();

        // Total buku
        $totalBuku = Buku::count();

        // Total pengguna
        $totalPengguna = User::where('role', 'peminjam')->count();

        // Peminjaman aktif
        $peminjamanAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->count();

        // Aktivitas terbaru
        $aktivitasTerbaru = [];
        $peminjaman = Peminjaman::with('user', 'buku')
                                 ->latest('created_at')
                                 ->limit(5)
                                 ->get();

        foreach ($peminjaman as $p) {
            $timeAgo = $p->created_at->diffForHumans();
            $aktivitasTerbaru[] = [
                'text' => $p->user->nama_lengkap . ' meminjam ' . $p->buku->judul,
                'time' => $timeAgo
            ];
        }

        return view('petugas.dashboard', [
            'peminjamanHariIni' => $peminjamanHariIni,
            'pengembalianHariIni' => $pengembalianHariIni,
            'terlambat' => $terlambat,
            'menungguVerifikasi' => $menungguVerifikasi,
            'totalBuku' => $totalBuku,
            'totalPengguna' => $totalPengguna,
            'peminjamanAktif' => $peminjamanAktif,
            'aktivitasTerbaru' => $aktivitasTerbaru
        ]);
    }

    // Buku Index untuk Petugas
    public function bukuIndex()
    {
        $bukus = Buku::with('kategori')->get();
        return view('petugas.buku', compact('bukus'));
    }

    // Peminjaman Index untuk Petugas - View active borrowings
    public function peminjamanIndex(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])->where('status_peminjaman', 'dipinjam');
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }
        
        $peminjaman = $query->paginate(15);
        $searchQuery = $request->query('search', '');
        
        return redirect()->route('petugas.dashboard');
    }

    // Pengembalian Index - Menampilkan daftar pengembalian
    public function pengembalianIndex(Request $request)
    {
        // Query untuk list pengembalian (status valid dan dikembalikan)
        $query = Peminjaman::with(['user', 'buku'])->whereIn('status_peminjaman', ['valid', 'dikembalikan'])->orderBy('tanggal_pengembalian', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $pengembalian = $query->paginate(15);

        return view('petugas.pengembalian', compact('pengembalian'));
    }

    // Export Konfirmasi to PDF
    public function exportKonfirmasi(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])->where('status_peminjaman', 'menunggu_konfirmasi');
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }
        
        $peminjaman = $query->get();
        
        $pdf = \PDF::loadView('petugas.exports.konfirmasi-pdf', compact('peminjaman'));
        return $pdf->download('Laporan_Konfirmasi_' . date('Y-m-d') . '.pdf');
    }


    public function exportPengembalian(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])->whereIn('status_peminjaman', ['valid', 'dikembalikan'])->orderBy('tanggal_pengembalian', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $pengembalian = $query->get();

        $pdf = \PDF::loadView('petugas.exports.pengembalian-pdf', compact('pengembalian'));
        return $pdf->download('Laporan_Pengembalian_' . date('Y-m-d') . '.pdf');
    }

    // Konfirmasi Index untuk Petugas
    public function konfirmasiIndex(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])
                            ->whereIn('status_peminjaman', ['menunggu_konfirmasi', 'disetujui', 'dipinjam']);
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_peminjam', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('buku', function($q2) use ($search) {
                      $q2->where('judul', 'LIKE', '%' . $search . '%');
                  });
            });
        }
        
        $peminjaman = $query->orderBy('tanggal_peminjaman', 'desc')->paginate(15);
        
        return view('petugas.konfirmasi', compact('peminjaman'));
    }

    // Denda Index untuk Petugas
    public function dendaIndex(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])
                           ->where('status_peminjaman', 'dikembalikan')
                           ->where('denda', '>', 0);
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }
        
        $denda = $query->orderBy('created_at', 'desc')->paginate(15);
        $searchQuery = $request->query('search', '');
        
        return view('petugas.denda', compact('denda', 'searchQuery'));
    }

    /**
     * Petugas Profile
     */
    public function profile()
    {
        $user = auth()->user();
        return view('petugas.profile', compact('user'));
    }

    /**
     * Petugas Edit Profile
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('petugas.edit-profile', compact('user'));
    }

    /**
     * Update Petugas Profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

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
                $validated['foto_profil'] = $filename;
            } catch (\Exception $e) {
                return back()->withErrors(['foto_profil' => 'Gagal menyimpan foto: ' . $e->getMessage()]);
            }
        }

        $user->update($validated);
        $user->refresh();

        return redirect()->route('petugas.profile')->with('success', 'Profile berhasil diperbarui');
    }

    /**
     * Delete Photo Profile
     */
    public function deletePhoto(Request $request)
    {
        $user = auth()->user();
        
        if ($user->foto_profil) {
            $oldPath = public_path('storage/profile/' . $user->foto_profil);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
            $user->foto_profil = null;
            $user->save();
        }
        
        return redirect()->route('petugas.profile.edit')->with('success', 'Foto profil berhasil dihapus!');
    }

    /**
     * Petugas Change Password Form
     */
    public function changePasswordForm()
    {
        return view('petugas.change-password');
    }

    /**
     * Update Petugas Password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($validated['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai']);
        }

        $user->update(['password' => Hash::make($validated['password_baru'])]);

        return redirect()->route('petugas.profile')->with('success', 'Password berhasil diubah');
    }

    /**
     * Delete Profile
     */
    public function deleteProfile(Request $request)
    {
        $user = auth()->user();
        auth()->logout();
        $user->forceDelete();
        return redirect()->route('login')->with('success', 'Profil berhasil dihapus!');
    }

    /**
     * Petugas - Kurangi denda peminjaman
     */
    public function kurangiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Set denda ke 0 (lunas)
        $peminjaman->update([
            'denda' => 0,
        ]);

        return back()->with('success', 'Denda telah dikurangi menjadi 0!');
    }

    /**
     * Petugas - Kirim notifikasi denda ke user
     */
    public function kirimNotifikasiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update flag notifikasi terkirim
        $peminjaman->update([
            'notifikasi_denda_sent' => true,
        ]);

        // Log aktivitas
        Aktivitas::create([
            'user_id' => Auth::user()->id,
            'tipe' => 'notifikasi_denda',
            'deskripsi' => 'Petugas mengirim notifikasi denda untuk buku ' . $peminjaman->buku->judul . ' kepada ' . $peminjaman->user->nama_lengkap,
        ]);

        return back()->with('success', 'Notifikasi denda berhasil dikirim ke pengguna!');
    }

    /**
     * Petugas Ulasan Index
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
        
        return view('petugas.ulasan', compact('ulasanList', 'kategoris', 'kategoriFilter'));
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

    /**
     * Petugas - Kembalikan Buku
     */
    public function kembaliBuku(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Validasi request
        $validated = $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'kondisi_buku' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan' => 'nullable|string',
        ]);

        // Hitung denda jika terlambat
        $now = Carbon::parse($validated['tanggal_pengembalian']);
        $batas_kembali = Carbon::parse($peminjaman->tanggal_pengembalian);
        $denda = 0;

        if ($now->greaterThan($batas_kembali)) {
            $hari_terlambat = $batas_kembali->diffInDays($now);
            $denda = $hari_terlambat * 5000;
        }

        // Handle rusak berat - tambahan denda
        if ($validated['kondisi_buku'] === 'rusak_berat') {
            $denda += 50000; // Denda tambahan untuk buku rusak berat
        }

        // Update peminjaman
        $peminjaman->update([
            'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
            'status_peminjaman' => 'dikembalikan',
            'denda' => $denda,
            'catatan_admin' => ($validated['catatan'] ?? '') . ' | Kondisi: ' . $validated['kondisi_buku'],
        ]);

        // Tambah stok buku
        $peminjaman->buku->increment('stok');

        // Log aktivitas
        Aktivitas::create([
            'user_id' => Auth::user()->id,
            'tipe' => 'pengembalian_buku',
            'deskripsi' => 'Petugas mencatat pengembalian buku "' . $peminjaman->buku->judul . '" dari ' . $peminjaman->user->nama_lengkap . ' dengan kondisi ' . $validated['kondisi_buku'],
        ]);

        return back()->with('success', 'Pengembalian buku berhasil dicatat!' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda, 0, ',', '.') : ''));
    }

    /**
     * Petugas - Approve peminjaman request
     */
    public function approveRequest(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status ke dipinjam
        $peminjaman->update([
            'status_peminjaman' => 'dipinjam',
            'catatan_admin' => $request->input('catatan_admin'),
        ]);

        // Kurangi stok buku
        $peminjaman->buku->decrement('stok');

        // Log aktivitas
        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_aktif',
            'deskripsi' => $user->nama_lengkap . ' peminjaman buku ' . $peminjaman->buku->judul . ' disetujui',
        ]);

        return back()->with('success', 'Peminjaman telah disetujui!');
    }

    /**
     * Petugas - Reject peminjaman request
     */
    public function rejectRequest(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status ke ditolak
        $peminjaman->update([
            'status_peminjaman' => 'ditolak',
            'alasan_penolakan' => $request->input('alasan_penolakan'),
        ]);

        // Log aktivitas
        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_ditolak',
            'deskripsi' => $user->nama_lengkap . ' permintaan peminjaman buku ' . $peminjaman->buku->judul . ' ditolak',
        ]);

        return back()->with('success', 'Peminjaman telah ditolak!');
    }

    /**
     * Petugas - Complete peminjaman request
     */
    public function completeRequest($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status ke dikembalikan
        $peminjaman->update([
            'status_peminjaman' => 'dikembalikan',
        ]);

        // Log aktivitas
        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_dikembalikan',
            'deskripsi' => $user->nama_lengkap . ' telah menyelesaikan peminjaman buku ' . $peminjaman->buku->judul,
        ]);

        return back()->with('success', 'Peminjaman telah diselesaikan!');
    }
}
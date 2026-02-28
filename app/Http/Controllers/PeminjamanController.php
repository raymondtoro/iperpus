<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Aktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function formPinjam($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        
        return view('peminjaman.form', compact('buku'));
    }

    public function prosesPinjam(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $user = Auth::user();

        $request->validate([
            'tanggal_pengembalian' => 'required|date|after:today',
            'nama_peminjam' => 'required|string',
        ]);

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $id,
            'nama_peminjam' => $request->nama_peminjam,
            'tanggal_peminjaman' => now(),
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status_peminjaman' => 'menunggu_konfirmasi',
        ]);

        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_baru',
            'deskripsi' => $user->nama_lengkekk . ' mengajukan peminjaman buku ' . $buku->judul,
        ]);

        return redirect()->route('buku.dipinjam')->with('success', 'Permintaan peminjaman berhasil dikirim! Sedang menunggu persetujuan admin/petugas.');
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        
        // Query ALL peminjaman tanpa filter status - selalu tampilkan semua
        $peminjaman = Peminjaman::where('user_id', $user->id)
                                ->with('buku.kategori')
                                ->orderBy('tanggal_peminjaman', 'desc')
                                ->paginate(10);
        
        // Ambil status dari request untuk highlight button (tapi tidak filter data)
        $currentStatus = $request->get('status', '');

        return view('peminjaman.riwayat', compact('peminjaman', 'currentStatus'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk aksi ini!');
        }

        $hariTerlambat = Carbon::parse($peminjaman->tanggal_pengembalian)->diffInDays(Carbon::now());
        $denda = 0;
        
        if ($hariTerlambat > 0) {
            $denda = $hariTerlambat * 5000;
        }

        $peminjaman->update([
            'status_peminjaman' => 'valid',
            'denda' => $denda,
        ]);

        $peminjaman->buku->increment('stok');

        $user = Auth::user();
        $bukuJudul = $peminjaman->buku->judul;
        
        if ($hariTerlambat > 0) {
            Aktivitas::create([
                'user_id' => $user->id,
                'tipe' => 'telat_kembalian',
                'deskripsi' => $user->nama_lengkekk . ' mengembalikan buku ' . $bukuJudul . ' (Terlambat ' . $hariTerlambat . ' hari)',
            ]);
        } else {
            Aktivitas::create([
                'user_id' => $user->id,
                'tipe' => 'pengembalian',
                'deskripsi' => $user->nama_lengkekk . ' mengembalikan buku ' . $bukuJudul,
            ]);
        }

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    public function adminIndex(Request $request)
    {
        $query = Peminjaman::with('user', 'buku');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkekk', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $peminjaman = $query->orderBy('tanggal_peminjaman', 'desc')->paginate(15);
        $searchQuery = $request->query('search', '');

        return view('admin.peminjaman.index', compact('peminjaman', 'searchQuery'));
    }

    public function adminKonfirmasi(Request $request)
    {
        $query = Peminjaman::with('user', 'buku')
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
        $searchQuery = $request->query('search', '');

        return view('admin.peminjaman.index', compact('peminjaman', 'searchQuery'));
    }

    public function approveRequest(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status_peminjaman' => 'dipinjam',
            'catatan_admin' => $request->input('catatan'),
        ]);

        $peminjaman->buku->decrement('stok');

        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_aktif',
            'deskripsi' => $user->nama_lengkekk . ' peminjaman buku ' . $peminjaman->buku->judul . ' disetujui',
        ]);

        return back()->with('success', 'Peminjaman telah disetujui!');
    }

    public function rejectRequest(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status_peminjaman' => 'ditolak',
            'alasan_penolakan' => $request->input('alasan_penolakan'),
        ]);

        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_ditolak',
            'deskripsi' => $user->nama_lengkekk . ' permintaan peminjaman buku ' . $peminjaman->buku->judul . ' ditolak',
        ]);

        return back()->with('success', 'Peminjaman telah ditolak!');
    }

    public function completeRequest($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status_peminjaman' => 'dikembalikan',
        ]);

        $user = $peminjaman->user;
        Aktivitas::create([
            'user_id' => $user->id,
            'tipe' => 'peminjaman_dikembalikan',
            'deskripsi' => $user->nama_lengkekk . ' telah menyelesaikan peminjaman buku ' . $peminjaman->buku->judul,
        ]);

        return back()->with('success', 'Peminjaman telah diselesaikan!');
    }

    public function adminDenda(Request $request)
    {
        $query = Peminjaman::with('user', 'buku')
                            ->where('status_peminjaman', 'dikembalikan')
                            ->where('denda', '>', 0);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkekk', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $denda = $query->orderBy('created_at', 'desc')->paginate(15);
        $searchQuery = $request->query('search', '');

        return view('admin.denda.index', compact('denda', 'searchQuery'));
    }

    public function kurangiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'denda' => 0,
        ]);

        return back()->with('success', 'Denda telah dikurangi menjadi 0!');
    }

    public function kirimNotifikasiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'notifikasi_denda_sent' => true,
        ]);

        Aktivitas::create([
            'user_id' => Auth::user()->id,
            'tipe' => 'notifikasi_denda',
            'deskripsi' => 'Admin mengirim notifikasi denda untuk buku ' . $peminjaman->buku->judul . ' kepada ' . $peminjaman->user->nama_lengkekk,
        ]);

        return back()->with('success', 'Notifikasi denda berhasil dikirim ke pengguna!');
    }

    public function batalkan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $user = Auth::user();

        if ($peminjaman->user_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses untuk aksi ini!');
        }

        if ($peminjaman->status_peminjaman !== 'menunggu_konfirmasi') {
            return back()->with('error', 'Hanya bisa membatalkan permintaan yang masih menunggu konfirmasi!');
        }

        $peminjaman->delete();

        return back()->with('success', 'Permintaan peminjaman berhasil dibatalkan!');
    }

    public function buktiPeminjaman($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])->findOrFail($id);
        $user = Auth::user();

        if ($peminjaman->user_id !== $user->id || $peminjaman->status_peminjaman !== 'dipinjam') {
            return redirect()->route('buku.dipinjam')->with('error', 'Akses ditolak!');
        }

        return view('peminjaman.bukti-peminjaman', compact('peminjaman'));
    }

    public function exportPdf(Request $request)
    {
        $query = Peminjaman::with('user', 'buku');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkekk', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $peminjaman = $query->orderBy('tanggal_peminjaman', 'desc')->get();
        
        $pdf = \PDF::loadView('admin.peminjaman.export-pdf', compact('peminjaman'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('peminjaman_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    public function adminPengembalian(Request $request)
    {
        $query = Peminjaman::with('user', 'buku')->whereIn('status_peminjaman', ['valid', 'dikembalikan', 'dipinjam']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama_lengkekk', 'LIKE', '%' . $search . '%');
            })->orWhereHas('buku', function($q) use ($search) {
                $q->where('judul', 'LIKE', '%' . $search . '%');
            });
        }

        $peminjaman = $query->orderBy('tanggal_peminjaman', 'desc')->paginate(15);
        $searchQuery = $request->query('search', '');

        return view('admin.pengembalian.index', compact('peminjaman', 'searchQuery'));
    }

    public function deletePengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        Aktivitas::create([
            'user_id' => auth()->id(),
            'tipe' => 'hapus_pengembalian',
            'deskripsi' => 'Menghapus riwayat pengembalian: ' . $peminjaman->buku->judul ?? 'N/A'
        ]);
        
        $peminjaman->delete();
        
        return redirect()->back()->with('success', 'Riwayat pengembalian berhasil dihapus');
    }
}
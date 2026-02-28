<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /* ================= USER ================= */

    public function koleksi(Request $request)
    {
        $query = Buku::with('kategori');
        
        // Filter berdasarkan kategori jika ada
        if ($request->has('kategori') && $request->kategori != 'semua') {
            $kategoriFilter = $request->kategori;
            $query->whereHas('kategori', function($q) use ($kategoriFilter) {
                $q->whereRaw('LOWER(nama_kategori) = ?', [strtolower($kategoriFilter)]);
            });
        }
        
        // Search berdasarkan judul atau penulis jika ada
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('judul', 'LIKE', '%' . $search . '%')
                  ->orWhere('penulis', 'LIKE', '%' . $search . '%');
        }
        
        $bukus = $query->get();
        $kategoris = Kategori::all();
        $activeKategori = $request->query('kategori', 'semua');
        $searchQuery = $request->query('search', '');
        
        return view('user.koleksi-buku', compact('bukus', 'kategoris', 'activeKategori', 'searchQuery'));
    }

   public function detail($id)
{
    $buku = Buku::with(['kategori', 'ulasans'])->findOrFail($id);
    
    // Hitung rating rata-rata
    $ratingAverage = $buku->ulasans->avg('rating');
    $ratingCount = $buku->ulasans->count();
    
    return view('buku.detail-buku', compact('buku', 'ratingAverage', 'ratingCount'));
}

    public function ulasan($id)
    {
        $buku = Buku::with(['kategori', 'ulasans'])->findOrFail($id);
        $ulasans = $buku->ulasans()->orderBy('tanggal', 'desc')->get();
        
        // Hitung rating rata-rata
        $ratingAverage = $ulasans->avg('rating');
        $ratingCount = $ulasans->count();
        
        return view('buku.ulasan', compact('buku', 'ulasans', 'ratingAverage', 'ratingCount'));
    }

    public function formUlasan($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.form-ulasan', compact('buku'));
    }


    /* ================= ADMIN CRUD ================= */

    public function index()
    {
        $bukus = Buku::with('kategori')->get();
        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $user = auth()->user();
        $view = $user->role === 'petugas' ? 'petugas.buku.create' : 'admin.buku.create';
        return view($view, compact('kategoris'));
    }

    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_terbit' => 'required|integer|min:1900|max:' . now()->year,
            'halaman' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'kode_buku' => 'nullable|string|max:50',
            'genre' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'deskripsi' => 'nullable|string',
            'is_populer' => 'nullable|boolean',
        ]);

        // Set default untuk is_populer jika tidak ada
        $validated['is_populer'] = $request->has('is_populer') ? true : false;

        // Handle cover upload
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets'), $filename);
            $validated['cover'] = $filename;
        }

        // Buat buku
        Buku::create($validated);

        $user = auth()->user();
        $redirectRoute = $user->role === 'petugas' ? 'petugas.buku' : 'buku.index';
        return redirect()->route($redirectRoute)->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = Kategori::all();
        $user = auth()->user();
        $view = $user->role === 'petugas' ? 'petugas.buku.edit' : 'admin.buku.edit';
        return view($view, compact('buku', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'tahun_terbit' => 'required|integer|min:1900|max:' . now()->year,
            'halaman' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
            'isbn' => 'nullable|string|max:20',
            'kode_buku' => 'nullable|string|max:50',
            'genre' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'deskripsi' => 'nullable|string',
            'is_populer' => 'nullable|boolean',
        ]);

        // Set default untuk is_populer jika tidak ada
        $validated['is_populer'] = $request->has('is_populer') ? true : false;

        // Handle cover upload jika ada file baru
        if ($request->hasFile('cover')) {
            // Hapus cover lama jika ada
            if ($buku->cover && file_exists(public_path('assets/' . $buku->cover))) {
                unlink(public_path('assets/' . $buku->cover));
            }
            
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets'), $filename);
            $validated['cover'] = $filename;
        }

        // Update buku
        $buku->update($validated);

        $user = auth()->user();
        $redirectRoute = $user->role === 'petugas' ? 'petugas.buku' : 'buku.index';
        return redirect()->route($redirectRoute)->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus cover jika ada
        if ($buku->cover && file_exists(public_path('assets/' . $buku->cover))) {
            unlink(public_path('assets/' . $buku->cover));
        }

        $buku->delete();

        $user = auth()->user();
        $redirectRoute = $user->role === 'petugas' ? 'petugas.buku' : 'buku.index';
        return redirect()->route($redirectRoute)->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Export buku ke PDF
     */
    public function exportPdf()
    {
        $bukus = Buku::with('kategori')->get();
        
        $pdf = \PDF::loadView('admin.buku.export-pdf', compact('bukus'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('buku_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Store Ulasan dari riwayat peminjaman
     */
    public function storeUlasan(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $user = Auth::user();

        // Validasi
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        // Buat ulasan baru
        \App\Models\Ulasan::create([
            'buku_id' => $id,
            'nama_pemberi' => $user->nama_lengkap,
            'inisial' => substr($user->nama_lengkap, 0, 1),
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
            'tanggal' => now(),
        ]);

        return redirect()->route('ulasan-buku', $id)->with('success', 'Ulasan berhasil disimpan!');
    }
}
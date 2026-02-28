@extends('layout.petugass')

@section('title', 'Kelola Denda')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin-peminjaman.css') }}">
<style>
.btn-kirim-notif {
    background: linear-gradient(135deg, #818cf8, #a78bfa);
    color: white;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    transition: 0.3s;
    font-family: 'Poppins', sans-serif;
    margin-right: 8px;
}

.btn-kirim-notif:hover {
    background: linear-gradient(135deg, #7c3aed, #818cf8);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(129, 140, 248, 0.3);
}

.btn-kurangi-denda {
    background: linear-gradient(135deg, #f97316, #fb923c);
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: 0.3s;
    font-family: 'Poppins', sans-serif;
}

.btn-kurangi-denda:hover {
    background: linear-gradient(135deg, #ea580c, #f97316);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
}

.dropdown-arrow {
    font-size: 12px;
}
</style>
@endsection

@section('content')
<h1>Denda</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif



        @if($denda->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Pengguna</th>
                            <th>Judul Buku</th>
                            <th>Keterlambatan</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($denda as $item)
                            @php
                                $hariTerlambat = \Carbon\Carbon::parse($item->tanggal_pengembalian)->diffInDays(\Carbon\Carbon::now());
                            @endphp
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <strong>{{ $item->user->nama_lengkap }}</strong>
                                        <small>{{ $item->user->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="book-info">
                                        <strong>{{ $item->buku->judul }}</strong>
                                        <small>{{ $item->buku->penulis }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($hariTerlambat > 0)
                                        <span class="badge badge-durasi" style="background: #ffe0e0; color: #c0392b;">{{ $hariTerlambat }} Hari</span>
                                    @else
                                        <span class="badge badge-durasi" style="background: #d4edda; color: #155724;">Sesuai Jadwal</span>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color: #c0392b; font-size: 16px;">Rp {{ number_format($item->denda, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if(!$item->notifikasi_denda_sent)
                                        <button type="button" class="btn-kirim-notif" onclick="openNotifModal({{ $item->id }}, '{{ $item->user->nama_lengkap }}', '{{ $item->buku->judul }}', {{ $item->denda }})">
                                            <i class="fas fa-bell"></i> Kirim Notifikasi
                                        </button>
                                    @else
                                        <span style="color: #16a34a; font-size: 12px;"><i class="fas fa-check"></i> Notifikasi Terkirim</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.denda.kurangi', $item->id) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-kurangi-denda" title="Kembalikan Nominal">
                                            <i class="fas fa-undo"></i> Kembali Nominal <span class="dropdown-arrow">↓</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px; text-align: center;">
                {{ $denda->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Tidak ada data denda</h3>
                <p>Belum ada pengguna dengan denda yang terdaftar</p>
            </div>
        @endif
    </div>
</div>

<!-- Modal Konfirmasi Notifikasi -->
<div id="notifModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <i class="fas fa-bell" style="font-size: 24px; color: #fbbf24;"></i>
            <h2 style="margin: 0; color: #333; font-size: 18px;">Konfirmasi Pengiriman Notifikasi</h2>
            <button onclick="closeNotifModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999; margin-left: auto;">×</button>
        </div>

        <form id="notifForm" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            @csrf
            <textarea id="notifMessage" name="message" placeholder="Kirim notifikasi denda keterlamabatan sebesar Rp 5.000 kepada peminjam nama peminjam?" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 13px; min-height: 100px; resize: vertical;"></textarea>

            <div style="display: flex; align-items: flex-start; gap: 10px; background: #e3f2fd; padding: 12px; border-radius: 6px;">
                <i class="fas fa-info-circle" style="color: #1976d2; font-size: 16px; margin-top: 3px;"></i>
                <p style="margin: 0; font-size: 13px; color: #1976d2;">Pengguna akan menerima notifikasi denda di halaman berandanya</p>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeNotifModal()" style="padding: 10px 20px; background: #e5e5e5; color: #333; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-family: 'Poppins', sans-serif;">Batal</button>
                <button type="submit" style="padding: 10px 20px; background: #16a34a; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-family: 'Poppins', sans-serif;">Kirim</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/admin.js') }}"></script>
<script>
let peminjamanId = null;

function openNotifModal(id, namaUser, judulBuku, denda) {
    peminjamanId = id;
    const message = 'Kirim notifikasi denda keterlamabatan sebesar Rp ' + new Intl.NumberFormat('id-ID').format(denda) + ' kepada ' + namaUser + '?';
    document.getElementById('notifMessage').value = message;
    document.getElementById('notifForm').action = '/admin/denda/' + id + '/kirim-notifikasi';
    document.getElementById('notifModal').style.display = 'flex';
}

function closeNotifModal() {
    document.getElementById('notifModal').style.display = 'none';
    document.getElementById('notifForm').reset();
}

document.getElementById('notifForm')?.addEventListener('submit', function(e) {
    // Allow normal form submission
});
</script>
@endsection

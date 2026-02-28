@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('css')
<style>
    /* Stats Cards */
    .stats {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
    }
    .stat {
        flex: 1;
        padding: 18px 20px;
        border-radius: 14px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
    }
    .orange { background: #ff8a2d; }
    .blue { background: #5d8cff; }
    .green { background: #31c36b; }
    .stat-left { display: flex; align-items: center; gap: 12px; }
    .stat i { font-size: 22px; background: rgba(255,255,255,0.2); padding: 10px; border-radius: 10px; }
    .stat p { font-size: 14px; margin-bottom: 2px; }
    .stat span { font-size: 18px; font-weight: 600; }

    /* Cards Row */
    .cards-row { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px; }
    .card { background: white; border-radius: 14px; box-shadow: 0 6px 16px rgba(0,0,0,0.05); overflow: hidden; }
    .card-title { background: linear-gradient(135deg, #ef4444, #f87171); color: white; padding: 12px 18px; font-weight: 600; }

    /* Activity */
    .activity { list-style: none; padding: 0; margin: 0; }
    .activity li { display: flex; flex-direction: column; gap: 4px; padding: 10px 16px; border-bottom: 1px solid #eee; font-size: 11px; }
    .activity li:last-child { border: none; }
    .activity li span:first-child { color: #333; font-weight: 500; }
    .activity li span:last-child { color: #999; font-size: 10px; }

    /* Books */
    .books { display: flex; gap: 40px; padding: 20px; }
    .book { text-align: center; }
    .book img { width: 90px; height: 130px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .book p { font-size: 14px; font-weight: 600; margin-top: 8px; }
    .book small { color: #777; }

    /* Info Section */
    .info-section { background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: 25px; padding: 0; overflow: hidden; border: 1px solid #efefef; }
    .info-title { font-size: 15px; font-weight: 600; padding: 18px 20px; color: #333; background: white; margin: 0; border-bottom: 1px solid #f0f0f0; }
    .info-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .info-table td { padding: 16px 20px; }
    .info-table tr { border-bottom: 1px solid #f0f0f0; }
    .info-table tr:last-child { border-bottom: none; }
    .label { width: 180px; color: #666; font-weight: 600; background: white; }
    .value { color: #333; }
    .info-actions { text-align: right; padding: 20px; background: white; border-top: 1px solid #f0f0f0; }
    .info-actions button { background: linear-gradient(135deg, #a78bfa, #d8b4fe); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-left: 10px; }

    /* Greeting */
    .greeting { color: #333; font-size: 15px; margin-bottom: 25px; }
    .greeting span { display: block; font-weight: 700; font-size: 18px; color: #a78bfa; margin-top: 5px; }
</style>
@endsection

@section('content')
<h1>Dashboard Admin</h1>
<p class="sub">selamat datang, Admin Iperpus!</p>

<div class="stats">
    <div class="stat orange">
        <div class="stat-left">
            <i class="fas fa-book"></i>
            <div>
                <p>Total Buku</p>
                <span>{{ $totalBuku ?? 0 }}</span>
            </div>
        </div>
    </div>
    <div class="stat blue">
        <div class="stat-left">
            <i class="fas fa-users"></i>
            <div>
                <p>Total pengguna</p>
                <span>{{ ($totalAdmin + $totalPetugas + $totalPeminjam) ?? 0 }}</span>
            </div>
        </div>
    </div>
    <div class="stat green">
        <div class="stat-left">
            <i class="fas fa-book-reader"></i>
            <div>
                <p>Peminjaman Aktif</p>
                <span>{{ $peminjamanAktif ?? 0 }}</span>
            </div>
        </div>
    </div>
</div>

<!-- ACTIVITIES & BOOKS ROW -->
<div class="cards-row">
    <div class="card">
        <div class="card-title">Aktivitas Terbaru</div>
        <ul class="activity">
            @forelse($aktivitas as $activity)
                <li>
                    <span>{{ $activity->deskripsi }}</span>
                    <span>{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</span>
                </li>
            @empty
                <li style="color: #999; text-align: center; padding: 30px 18px;">Tidak ada aktivitas terbaru</li>
            @endforelse
        </ul>
    </div>
    <div class="card">
        <div class="card-title">Buku Terpopuler</div>
        <div class="books">
            <div class="book"><img src="{{ asset('assets/sihirp.jpg') }}"><p>Sihir Perempuan</p><small>50x dipinjam</small></div>
            <div class="book"><img src="{{ asset('assets/dilan.jpg') }}"><p>Dilan 1990</p><small>60x dipinjam</small></div>
            <div class="book"><img src="{{ asset('assets/negeri5menara.jpg') }}"><p>Negeri 5 Menara</p><small>55x dipinjam</small></div>
        </div>
    </div>
</div>

<!-- INFO PERPUS -->
<div class="info-section">
    <h3 class="info-title">Info Perpustakaan :</h3>
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:15px; padding:12px; background:#d4edda; color:#155724; border-left:4px solid #155724; border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif
    <form method="POST" action="{{ route('admin.info-perpustakaan.update') }}">
        @csrf
        <table class="info-table">
            <tr>
                <td class="label">Lokasi</td>
                <td class="value">
                    <span id="lokasiText">{{ $infoPerpus->lokasi ?? 'Perpustakaan IPerpus' }}</span>
                    <input type="text" id="lokasiInput" name="lokasi" value="{{ $infoPerpus->lokasi ?? 'Perpustakaan IPerpus' }}" style="display:none; width:100%; padding:8px; border:1px solid #ddd; border-radius:4px;">
                </td>
            </tr>
            <tr>
                <td class="label">Jam Operasional</td>
                <td class="value">
                    <span id="jamText">{{ $infoPerpus->jam_operasional ?? 'Senin-Kamis : 08.00-17.00 | Jumat-Minggu : Tutup' }}</span>
                    <input type="text" id="jamInput" name="jam_operasional" value="{{ $infoPerpus->jam_operasional ?? 'Senin-Kamis : 08.00-17.00 | Jumat-Minggu : Tutup' }}" style="display:none; width:100%; padding:8px; border:1px solid #ddd; border-radius:4px;">
                </td>
            </tr>
        </table>
        <div class="info-actions">
            <button type="button" id="editBtn" onclick="editInfo()">Edit</button>
            <button type="submit" id="saveBtn" style="display:none;">Simpan</button>
        </div>
    </form>
</div>
@endsection

@section('js')
<script>
function editInfo(){
    document.getElementById('lokasiText').style.display="none";
    document.getElementById('jamText').style.display="none";
    document.getElementById('lokasiInput').style.display="inline-block";
    document.getElementById('jamInput').style.display="inline-block";
    document.getElementById('editBtn').style.display="none";
    document.getElementById('saveBtn').style.display="inline-block";
}
</script>
@endsection
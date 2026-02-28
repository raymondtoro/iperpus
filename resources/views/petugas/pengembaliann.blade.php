@extends('layout.petugass')

@section('title', 'Kelola Peminjaman')

@section('content')
<style>
    .peminjaman-container {
        max-width: 1300px;
        margin: 240px 20px 20px 20px;
        padding: 0;
        min-height: 100vh;
    }

    .page-header {
        margin-bottom: 30px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 800;
        color: #a78bfa;
        margin: 0 0 8px 0;
    }

    .page-subtitle {
        color: #718096;
        font-size: 15px;
        margin: 0;
        font-weight: 500;
    }

    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 5px solid;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #c1f7d9 100%);
        color: #065f46;
        border-left-color: #10b981;
    }

    .alert-error {
        background: linear-gradient(135deg, #fee2e2 0%, #fdd1d1 100%);
        color: #991b1b;
        border-left-color: #ef4444;
    }

    .alert strong {
        font-weight: 700;
    }

    .card-container {
        background: white;
        padding: 32px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-size: 24px;
        font-weight: 800;
        color: #1a202c;
        margin: 0 0 28px 0;
        padding-bottom: 16px;
        border-bottom: 3px solid #a78bfa;
        display: inline-block;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #9ca3af;
    }

    .empty-state-icon {
        font-size: 72px;
        margin-bottom: 20px;
        opacity: 0.25;
    }

    .empty-state-title {
        font-size: 22px;
        font-weight: 800;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .empty-state-desc {
        font-size: 15px;
        color: #9ca3af;
    }

    /* Table Styles */
    .peminjaman-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .peminjaman-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }
    
    .peminjaman-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .peminjaman-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background 0.2s;
    }
    
    .peminjaman-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .peminjaman-table td {
        padding: 14px 16px;
        font-size: 13px;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .user-name {
        font-weight: 700;
        color: #1a202c;
    }

    .user-email {
        color: #9ca3af;
        font-size: 12px;
    }

    .denda-display {
        color: #b45309;
        font-weight: 700;
    }
    
    .btn-action-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-kembalikan {
        background: linear-gradient(135deg, #a78bfa, #8b5cf6);
        color: white;
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    
    .btn-kembalikan:hover {
        box-shadow: 0 2px 8px rgba(167, 139, 250, 0.3);
        transform: translateY(-2px);
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        animation: fadeIn 0.3s ease;
        backdrop-filter: blur(2px);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal.show {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background-color: white;
        padding: 32px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 500px;
        width: 90%;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .modal-header {
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 3px solid #a78bfa;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        margin-bottom: 10px;
        font-weight: 800;
        color: #1a202c;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 12px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
        font-weight: 500;
    }

    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #a78bfa;
        box-shadow: 0 0 0 4px rgba(167, 139, 250, 0.1);
        background: linear-gradient(135deg, #ffffff 0%, #f8f7ff 100%);
    }

    .form-select {
        cursor: pointer;
    }

    .form-select option {
        padding: 8px;
        font-weight: 500;
    }

    .modal-footer {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-cancel {
        background-color: #e5e7eb;
        color: #374151;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 800;
        transition: all 0.2s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-cancel:hover {
        background-color: #d1d5db;
    }

    .btn-submit {
        background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s ease;
        box-shadow: 0 3px 12px rgba(167, 139, 250, 0.3);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 16px rgba(167, 139, 250, 0.4);
    }

    @media (max-width: 768px) {
        .peminjaman-container {
            margin: 240px 10px 10px 10px;
        }
        
        .peminjaman-table {
            font-size: 12px;
        }

        .peminjaman-table th,
        .peminjaman-table td {
            padding: 10px 8px;
        }
        
        .page-title {
            font-size: 26px;
        }
        
        .section-title {
            font-size: 20px;
        }

        .btn-kembalikan {
            padding: 6px 10px;
            font-size: 11px;
        }
    }
</style>

<div class="peminjaman-container">
    <div class="page-header">
        <h1 class="page-title">Kelola Pengembalian Buku</h1>
        <p class="page-subtitle">Kelola peminjaman dan pengembalian buku</p>
    </div>

    @if ($message = Session::get('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle" style="font-size: 20px;"></i>
        <div><strong>Sukses!</strong> {{ $message }}</div>
    </div>
    @endif

    @if ($message = Session::get('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i>
        <div><strong>Gagal!</strong> {{ $message }}</div>
    </div>
    @endif

    <div class="card-container">
        @if(($peminjaman ?? collect())->filter(function($item) { return $item->status_peminjaman === 'dipinjam' || $item->status_peminjaman === 'Dipinjam'; })->count() === 0)
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <div class="empty-state-title">Tidak ada peminjaman aktif</div>
            <div class="empty-state-desc">Semua buku telah dikembalikan ✨</div>
        </div>
        @else
        <table class="peminjaman-table">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Mulai</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman ?? [] as $item)
                @if($item->status_peminjaman === 'dipinjam' || $item->status_peminjaman === 'Dipinjam')
                <tr>
                    <td>
                        <div class="user-info">
                            <div class="user-name">{{ $item->user->nama_lengkap ?? 'N/A' }}</div>
                            <div class="user-email">{{ $item->user->email ?? 'N/A' }}</div>
                        </div>
                    </td>
                    <td>{{ $item->buku->judul ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $now = \Carbon\Carbon::now();
                            $kembali = \Carbon\Carbon::parse($item->tanggal_pengembalian);
                            $denda = 0;
                            if ($now->greaterThan($kembali)) {
                                $days = $kembali->diffInDays($now);
                                $denda = $days * 5000;
                            }
                        @endphp
                        <span class="denda-display">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <div class="btn-action-group">
                            <button class="btn-kembalikan" onclick="openModal({{ $item->id }})">
                                <i class="fas fa-check"></i> Kembalikan
                            </button>
                        </div>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

<!-- Modal Pengembalian -->
<div id="pengembalianModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Konfirmasi Pengembalian Buku</h2>
        </div>
        <form id="pengembalianForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Tanggal Pengembalian</label>
                <input type="date" name="tanggal_pengembalian" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kondisi Buku</label>
                <select name="kondisi_buku" class="form-select" required>
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="baik">✓ Baik</option>
                    <option value="rusak_ringan">⚠ Rusak Ringan</option>
                    <option value="rusak_berat">✗ Rusak Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan (Opsional)</label>
                <textarea name="catatan" class="form-input" rows="3" placeholder="Catatan tambahan tentang pengembalian buku..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(peminjamanId) {
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="tanggal_pengembalian"]').value = today;
    document.getElementById('pengembalianForm').action = '/petugas/peminjaman/' + peminjamanId + '/kembalikan';
    document.getElementById('pengembalianModal').classList.add('show');
}

function closeModal() {
    document.getElementById('pengembalianModal').classList.remove('show');
}

document.getElementById('pengembalianModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection

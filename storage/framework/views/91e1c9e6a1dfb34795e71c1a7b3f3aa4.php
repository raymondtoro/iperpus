

<?php $__env->startSection('title', 'Konfirmasi Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .konfirmasi-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .konfirmasi-table thead {
        background: linear-gradient(180deg, #667eea, #5568d3);
        color: white;
    }
    
    .konfirmasi-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .konfirmasi-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background 0.2s;
    }
    
    .konfirmasi-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .konfirmasi-table td {
        padding: 14px 16px;
        font-size: 13px;
    }
    
    .btn-action-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .input-form-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 12px;
        font-weight: 700;
        color: #7f8c8d;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group input,
    .form-group select {
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: "Poppins", sans-serif;
        font-size: 13px;
        transition: all 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-row-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-submit {
        background: #667eea;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
    }

    .btn-submit:hover {
        background: #5568d3;
        transform: translateY(-1px);
    }

    .btn-reset {
        background: #e2e8f0;
        color: #7f8c8d;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
    }

    .btn-reset:hover {
        background: #cbd5e0;
    }
</style>

<h1 style="margin-bottom: 20px; color: #a78bfa;">Konfirmasi Peminjaman</h1>

<?php if(session('success')): ?>
    <div style='background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #155724;'>
        <i class='fas fa-check-circle'></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div style='background: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #721c24;'>
        <i class='fas fa-exclamation-circle'></i> <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div style='display: flex; gap: 20px; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: 20px;'>
    <form method='GET' style='display: flex; gap: 10px; align-items: center; flex: 1; min-width: 300px;'>
        <input type='text' name='search' placeholder='Cari peminjam atau buku...' value='<?php echo e(request("search")); ?>' style='padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-family: "Poppins", sans-serif; flex: 1; max-width: 350px; transition: all 0.2s;' onfocus="this.style.borderColor='#667eea';" onblur="this.style.borderColor='#ddd';">
        <button type='submit' style='background: #667eea; padding: 10px 20px; border: none; border-radius: 6px; color: white; cursor: pointer; font-weight: 600; white-space: nowrap; transition: all 0.2s; font-family: "Poppins", sans-serif;' onmouseover="this.style.background='#5568d3';" onmouseout="this.style.background='#667eea';">Cari</button>
    </form>
    <a href='<?php echo e(route("petugas.konfirmasi.export")); ?>' style='background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;' onmouseover="this.style.background='#059669'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#10b981'; this.style.transform='none';"><i class='fas fa-file-pdf'></i> Export PDF</a>
</div>

<?php if($peminjaman->count() > 0): ?>
<div style="overflow-x: auto; border-radius: 8px;">
    <table class='konfirmasi-table'>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Mulai</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pinjam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong style="color: #333;"><?php echo e($pinjam->nama_peminjam ?? 'N/A'); ?></strong></td>
                    <td><?php echo e($pinjam->buku->judul ?? 'N/A'); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d M Y')); ?></td>
                    <td><?php echo e($pinjam->tanggal_pengembalian ? \Carbon\Carbon::parse($pinjam->tanggal_pengembalian)->format('d M Y') : '-'); ?></td>
                    <td>
                        <?php if($pinjam->status_peminjaman === 'menunggu_konfirmasi'): ?>
                            <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block; background: #fef3c7; color: #92400e;'>
                                <i class="fas fa-hourglass-half"></i> Menunggu Aksi
                            </span>
                        <?php elseif($pinjam->status_peminjaman === 'disetujui'): ?>
                            <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block; background: #c7d2fe; color: #3730a3;'>
                                <i class="fas fa-check"></i> Disetujui
                            </span>
                        <?php elseif($pinjam->status_peminjaman === 'dipinjam'): ?>
                            <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block; background: #dbeafe; color: #0c4a6e;'>
                                <i class="fas fa-book"></i> Dipinjam
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-action-group">
                            <?php if($pinjam->status_peminjaman === 'menunggu_konfirmasi'): ?>
                                <button style='background: #dcfce7; color: #166534; border: none; padding: 6px 12px; border-radius: 5px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif;' onclick='approveRequest(<?php echo e($pinjam->id); ?>)' onmouseover="this.style.background='#bbf7d0'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#dcfce7'; this.style.transform='none';"><i class="fas fa-check"></i> Setuju</button>
                                <button style='background: #fee2e2; color: #991b1b; border: none; padding: 6px 12px; border-radius: 5px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif;' onclick='rejectRequest(<?php echo e($pinjam->id); ?>)' onmouseover="this.style.background='#fecaca'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#fee2e2'; this.style.transform='none';"><i class="fas fa-times"></i> Tolak</button>
                            <?php elseif($pinjam->status_peminjaman === 'disetujui'): ?>
                                <button style='background: #dcfce7; color: #166534; border: none; padding: 6px 12px; border-radius: 5px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif;' onclick='finalizeRequest(<?php echo e($pinjam->id); ?>)' onmouseover="this.style.background='#bbf7d0'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#dcfce7'; this.style.transform='none';"><i class="fas fa-check"></i> Selesai</button>
                            <?php elseif($pinjam->status_peminjaman === 'dipinjam'): ?>
                                <button style='background: #dcfce7; color: #166534; border: none; padding: 6px 12px; border-radius: 5px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif;' onclick='completeRequest(<?php echo e($pinjam->id); ?>)' onmouseover="this.style.background='#bbf7d0'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#dcfce7'; this.style.transform='none';"><i class="fas fa-check"></i> Selesai</button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    <?php echo e($peminjaman->links()); ?>

</div>
<?php else: ?>
    <div style='text-align: center; padding: 60px 20px; color: #999; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'>
        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 15px; display: block; opacity: 0.5;'></i>
        <p style="font-size: 14px; margin: 0;">Belum ada peminjaman menunggu konfirmasi</p>
    </div>
<?php endif; ?>

<!-- Approve Modal -->
<div id='approveModal' class='modal' style='display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;'>
    <div style='background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-width: 400px; width: 90%;'>
        <h3 style='margin: 0 0 10px 0;'>Setujui Peminjaman</h3>
        <p style='color: #666; margin: 0 0 20px 0;'>Tambahkan catatan admin (opsional)</p>
        <form id='approveForm' method='POST'>
            <?php echo csrf_field(); ?>
            <div style='margin: 16px 0;'>
                <label style='display: block; font-size: 12px; font-weight: 700; color: #7f8c8d; margin-bottom: 6px;'>Catatan Admin</label>
                <textarea name='catatan_admin' style='width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-family: "Poppins", sans-serif; font-size: 13px; resize: vertical;' rows='4' placeholder='Catatan akan dicatat dalam sistem'></textarea>
            </div>
            <div style='display: flex; gap: 10px; margin-top: 20px;'>
                <button type='button' onclick='closeApproveModal()' style='flex: 1; padding: 10px 16px; background: #e2e8f0; color: #7f8c8d; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Batal</button>
                <button type='submit' style='flex: 1; padding: 10px 16px; background: #667eea; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Setujui</button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id='rejectModal' class='modal' style='display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;'>
    <div style='background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); max-width: 400px; width: 90%;'>
        <h3 style='margin: 0 0 10px 0;'>Tolak Peminjaman</h3>
        <p style='color: #666; margin: 0 0 20px 0;'>Berikan alasan penolakan</p>
        <form id='rejectForm' method='POST'>
            <?php echo csrf_field(); ?>
            <div style='margin: 16px 0;'>
                <label style='display: block; font-size: 12px; font-weight: 700; color: #7f8c8d; margin-bottom: 6px;'>Alasan Penolakan</label>
                <textarea name='alasan_penolakan' style='width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-family: "Poppins", sans-serif; font-size: 13px; resize: vertical;' rows='4' placeholder='Pengguna akan melihat alasan ini' required></textarea>
            </div>
            <div style='display: flex; gap: 10px; margin-top: 20px;'>
                <button type='button' onclick='closeRejectModal()' style='flex: 1; padding: 10px 16px; background: #e2e8f0; color: #7f8c8d; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Batal</button>
                <button type='submit' style='flex: 1; padding: 10px 16px; background: #f5576c; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;'>Tolak</button>
            </div>
        </form>
    </div>
</div>

<script>
function approveRequest(id) {
    openApproveModal(id);
}

function rejectRequest(id) {
    openRejectModal(id);
}

function openApproveModal(id) {
    document.getElementById('approveForm').action = `/petugas/konfirmasi/${id}/approve`;
    document.getElementById('approveModal').style.display = 'flex';
}

function closeApproveModal() {
    document.getElementById('approveModal').style.display = 'none';
}

function openRejectModal(id) {
    document.getElementById('rejectForm').action = `/petugas/konfirmasi/${id}/reject`;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}

function completeRequest(id) {
    if (confirm('Apakah Anda yakin ingin menyelesaikan peminjaman ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/petugas/peminjaman/${id}/complete`;
        form.innerHTML = '<?php echo csrf_field(); ?>';
        document.body.appendChild(form);
        form.submit();
    }
}

function finalizeRequest(id) {
    if (confirm('Finalisasi peminjaman ini? Stock buku akan dikurangi.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/petugas/konfirmasi/${id}/finalize`;
        form.innerHTML = '<?php echo csrf_field(); ?>';
        document.body.appendChild(form);
        form.submit();
    }
}

function finalizeRequest(id) {
    if (confirm('Finalisasi peminjaman ini? Stock buku akan dikurangi.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/petugas/konfirmasi/${id}/finalize`;
        form.innerHTML = '<?php echo csrf_field(); ?>';
        document.body.appendChild(form);
        form.submit();
    }
}

document.addEventListener('click', function(event) {
    const approveModal = document.getElementById('approveModal');
    const rejectModal = document.getElementById('rejectModal');
    
    if (event.target === approveModal) {
        closeApproveModal();
    }
    if (event.target === rejectModal) {
        closeRejectModal();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.petugass', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iperpus\resources\views/petugas/konfirmasi.blade.php ENDPATH**/ ?>
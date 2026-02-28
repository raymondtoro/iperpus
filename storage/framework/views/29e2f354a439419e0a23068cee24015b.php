

<?php $__env->startSection('title', 'Pengembalian Buku'); ?>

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

    .btn-export {
        background: #8b5cf6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-family: "Poppins", sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .btn-export:hover {
        background: #7c3aed;
        transform: translateY(-1px);
    }
</style>

<h1 style="margin-bottom: 20px; color: #a78bfa;">Pengembalian Buku</h1>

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
    <a href='<?php echo e(route("petugas.pengembalian.export")); ?>' style='background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: "Poppins", sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;' onmouseover="this.style.background='#059669'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#10b981'; this.style.transform='none';"><i class='fas fa-file-pdf'></i> Export PDF</a>
</div>

<?php if($pengembalian->count() > 0): ?>
<div style="overflow-x: auto; border-radius: 8px;">
    <table class='konfirmasi-table'>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Mulai Pinjam</th>
                <th>Tgl Pengembalian</th>
                <th>Kondisi Buku</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $pengembalian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kembali): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong style="color: #333;"><?php echo e($kembali->user->nama_lengkap ?? 'N/A'); ?></strong></td>
                    <td><?php echo e($kembali->buku->judul ?? 'N/A'); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($kembali->tanggal_peminjaman)->format('d M Y')); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($kembali->tanggal_pengembalian)->format('d M Y')); ?></td>
                    <td>
                        <?php
                            $kondisi = 'baik';
                            if (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_berat') !== false) {
                                $kondisi = 'rusak_berat';
                            } elseif (strpos($kembali->catatan_admin ?? '', 'Kondisi: rusak_ringan') !== false) {
                                $kondisi = 'rusak_ringan';
                            }
                        ?>
                        <span style='padding: 6px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; display: inline-block;
                            <?php if($kondisi === 'baik'): ?> background: #dcfce7; color: #166534;
                            <?php elseif($kondisi === 'rusak_ringan'): ?> background: #fef3c7; color: #92400e;
                            <?php elseif($kondisi === 'rusak_berat'): ?> background: #fee2e2; color: #991b1b;
                            <?php endif; ?>'>
                            <?php if($kondisi === 'baik'): ?>
                                <i class="fas fa-check-circle"></i> Baik
                            <?php elseif($kondisi === 'rusak_ringan'): ?>
                                <i class="fas fa-exclamation-circle"></i> Rusak Ringan
                            <?php elseif($kondisi === 'rusak_berat'): ?>
                                <i class="fas fa-times-circle"></i> Rusak Berat
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <?php if($kembali->denda > 0): ?>
                            <span style='color: #b45309; font-weight: 700;'>Rp <?php echo e(number_format($kembali->denda, 0, ',', '.')); ?></span>
                        <?php else: ?>
                            <span style='color: #999;'>Rp 0</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    <?php echo e($pengembalian->links()); ?>

</div>
<?php else: ?>
    <div style='text-align: center; padding: 60px 20px; color: #999; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);'>
        <i class='fas fa-inbox' style='font-size: 48px; margin-bottom: 15px; display: block; opacity: 0.5;'></i>
        <p style="font-size: 14px; margin: 0;">Belum ada pengembalian buku</p>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.petugass', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iperpus\resources\views/petugas/pengembalian.blade.php ENDPATH**/ ?>
<div>
    <h1 style="margin-bottom: 1rem;">
        <i class="fas fa-list"></i> Laporan Saya
    </h1>
    
    <!-- Filters -->
    <div style="margin-bottom: 2rem; display: flex; gap: 1rem;">
        <form style="display: flex; gap: 1rem; flex: 1;">
            <select class="form-control" name="status" onchange="this.form.submit()" style="max-width: 200px;">
                <option value="">-- Semua Status --</option>
                <option value="pending_verification" <?php echo $currentStatus === 'pending_verification' ? 'selected' : ''; ?>>Menunggu Verifikasi</option>
                <option value="processing" <?php echo $currentStatus === 'processing' ? 'selected' : ''; ?>>Diproses</option>
                <option value="in_repair" <?php echo $currentStatus === 'in_repair' ? 'selected' : ''; ?>>Dalam Perbaikan</option>
                <option value="completed" <?php echo $currentStatus === 'completed' ? 'selected' : ''; ?>>Selesai</option>
                <option value="rejected" <?php echo $currentStatus === 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
            </select>
        </form>
        <a href="/SMARTFIX/public/index.php?page=create-report" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Laporan Baru
        </a>
    </div>
    
    <!-- Reports Table -->
    <div class="card">
        <?php if (!empty($reports)): ?>
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>No. Laporan</th>
                        <th>Judul</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($report['report_number']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($report['title'], 0, 30)); ?></td>
                            <td><?php echo htmlspecialchars($report['location_name']); ?></td>
                            <td><?php echo \Utils\Helper::getStatusBadge($report['status']); ?></td>
                            <td><?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?></td>
                            <td><?php echo \Utils\Helper::formatDate($report['created_at']); ?></td>
                            <td>
                                <a href="/SMARTFIX/public/index.php?page=report-detail&id=<?php echo $report['id']; ?>" 
                                   class="btn btn-sm btn-outline">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($pagination['totalPages'] > 1): ?>
                <div style="padding: 1rem; text-align: center;">
                    <?php if ($pagination['hasPreviousPage']): ?>
                        <a href="/SMARTFIX/public/index.php?page=my-reports&status=<?php echo urlencode($currentStatus); ?>&page=<?php echo $pagination['currentPage'] - 1; ?>" 
                           class="btn btn-sm btn-outline">Sebelumnya</a>
                    <?php endif; ?>
                    
                    <span style="margin: 0 1rem; color: var(--text-secondary);">
                        Halaman <?php echo $pagination['currentPage']; ?> dari <?php echo $pagination['totalPages']; ?>
                    </span>
                    
                    <?php if ($pagination['hasNextPage']): ?>
                        <a href="/SMARTFIX/public/index.php?page=my-reports&status=<?php echo urlencode($currentStatus); ?>&page=<?php echo $pagination['currentPage'] + 1; ?>" 
                           class="btn btn-sm btn-outline">Berikutnya</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="padding: 3rem; text-align: center;">
                <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-tertiary); margin-bottom: 1rem; display: block;"></i>
                <p style="color: var(--text-secondary);">Belum ada laporan dengan filter ini.</p>
                <a href="/SMARTFIX/public/index.php?page=create-report" class="btn btn-primary mt-2">
                    <i class="fas fa-plus"></i> Buat Laporan
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-chart-line"></i> Dashboard Siswa
    </h1>
    
    <!-- KPI Cards -->
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-4"><div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Total Laporan</p>
                    <h2 style="margin: 0.5rem 0 0 0;"><?php echo $myReports; ?></h2>
                </div>
                <div style="font-size: 2.5rem; color: var(--color-primary); opacity: 0.2;">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div></div>
        
        <div class="col-12 col-md-4"><div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Laporan Selesai</p>
                    <h2 style="margin: 0.5rem 0 0 0;"><?php echo $completedReports; ?></h2>
                </div>
                <div style="font-size: 2.5rem; color: var(--color-success); opacity: 0.2;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div></div>
        
        <div class="col-12 col-md-4"><div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Total Poin</p>
                    <h2 style="margin: 0.5rem 0 0 0;"><?php echo $totalPoints; ?></h2>
                </div>
                <div style="font-size: 2.5rem; color: var(--color-warning); opacity: 0.2;">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div></div>
    </div>
    
    <!-- Recent Reports -->
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Laporan Terbaru</h3>
                <a href="/SMARTFIX/public/index.php?page=my-reports" class="btn btn-sm btn-outline">
                    <i class="fas fa-arrow-right"></i> Lihat Semua
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <?php if (!empty($recentReports)): ?>
                <div class="table-responsive">
                    <table class="table">
                    <thead>
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentReports as $report): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($report['report_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($report['title']); ?></td>
                                <td><?php echo htmlspecialchars($report['location_name']); ?></td>
                                <td><?php echo \Utils\Helper::getStatusBadge($report['status']); ?></td>
                                <td><?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?></td>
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
            <?php else: ?>
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-tertiary); margin-bottom: 1rem; display: block;"></i>
                    <p style="color: var(--text-secondary);">Belum ada laporan. <a href="/SMARTFIX/public/index.php?page=create-report">Buat laporan sekarang</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

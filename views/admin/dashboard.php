<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-chart-line"></i> Dashboard Admin
    </h1>
    
    <!-- KPI Cards - Responsive Grid -->
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Total Laporan</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo $stats['total']; ?></h2>
                <small class="form-text">Semua laporan</small>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Pending</p>
                <h2 style="margin: 0.5rem 0 0 0; color: var(--color-warning);"><?php echo $stats['pending']; ?></h2>
                <small class="form-text">Menunggu verifikasi</small>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Dalam Perbaikan</p>
                <h2 style="margin: 0.5rem 0 0 0; color: var(--color-primary);"><?php echo $stats['in_repair']; ?></h2>
                <small class="form-text">Sedang dikerjakan</small>
            </div>
        </div>
        
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Selesai</p>
                <h2 style="margin: 0.5rem 0 0 0; color: var(--color-success);"><?php echo $stats['completed']; ?></h2>
                <small class="form-text">Sudah diperbaiki</small>
            </div>
        </div>
    </div>
    
    <!-- Summary Stats - Responsive Grid -->
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Total User</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo $totalUsers; ?></h2>
            </div>
        </div>
        
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Staff Maintenance</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo $maintenanceStaff; ?></h2>
            </div>
        </div>
        
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Siswa Terdaftar</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo $students; ?></h2>
            </div>
        </div>
    </div>
    
    <!-- Recent Reports -->
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Laporan Terbaru</h3>
                <a href="/SMARTFIX/public/index.php?page=admin-reports" class="btn btn-sm btn-outline">
                    <i class="fas fa-arrow-right"></i> Kelola Laporan
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <?php if (!empty($recentReports)): ?>
                <div class="table-responsive">
                    <table class="table" style="font-size: 0.875rem;">
                    <thead>
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Pelapor</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentReports as $report): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($report['report_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($report['title'], 0, 25)); ?></td>
                                <td><?php echo htmlspecialchars($report['category_name'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($report['user_name']); ?></td>
                                <td><?php echo \Utils\Helper::getStatusBadge($report['status']); ?></td>
                                <td><?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?></td>
                                <td>
                                    <a href="/SMARTFIX/public/index.php?page=admin-reports&id=<?php echo $report['id']; ?>" 
                                       class="btn btn-sm btn-outline">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

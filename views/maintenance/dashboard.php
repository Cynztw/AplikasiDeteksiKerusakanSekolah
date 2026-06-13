<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-tasks"></i> Dashboard Petugas Maintenance
    </h1>
    
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-6">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Tugas Aktif</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo $activeCount; ?></h2>
            </div>
        </div>
        
        <div class="col-12 col-md-6">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Total Tugas</p>
                <h2 style="margin: 0.5rem 0 0 0;"><?php echo count($assignments); ?></h2>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0;">Tugas Saya</h3>
        </div>
        
        <div class="card-body">
            <?php if (!empty($assignments)): ?>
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
                        <?php foreach ($assignments as $assignment): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($assignment['report_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($assignment['title'], 0, 30)); ?></td>
                                <td><?php echo htmlspecialchars($assignment['location_name']); ?></td>
                                <td><?php echo \Utils\Helper::getStatusBadge($assignment['status']); ?></td>
                                <td><?php echo \Utils\Helper::getPriorityBadge($assignment['priority']); ?></td>
                                <td>
                                    <a href="/SMARTFIX/public/index.php?page=maintenance-task&id=<?php echo $assignment['report_id']; ?>" 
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
                    <p style="color: var(--text-secondary);">Tidak ada tugas</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Real-time polling for new assignments
(function() {
    let lastAssignmentCount = <?php echo count($assignments); ?>;
    let pollingInterval = null;

    function checkForNewAssignments() {
        fetch('/SMARTFIX/public/index.php?page=maintenance-assignments-api', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) return;

            const currentCount = data.totalCount;
            const activeCount = data.activeCount;

            // Update KPI cards
            document.querySelector('h2').textContent = activeCount;
            const cards = document.querySelectorAll('.card h2');
            if (cards.length > 1) {
                cards[1].textContent = currentCount;
            }

            // If new assignment(s) added, reload table
            if (currentCount > lastAssignmentCount || activeCount > 0) {
                lastAssignmentCount = currentCount;
                updateAssignmentTable(data.assignments);
                Utils.showNotification('Ada tugas baru untuk Anda!', 'info');
            }
        })
        .catch(error => {
            console.error('Polling error:', error);
        });
    }

    function updateAssignmentTable(assignments) {
        const table = document.querySelector('table tbody');
        const emptyState = document.querySelector('[style*="text-align: center"]');
        
        if (!table && !emptyState) return;

        if (assignments.length === 0) {
            // Show empty state
            if (emptyState) return; // Already showing
            if (table) {
                table.parentElement.parentElement.innerHTML = `
                    <div style="text-align: center; padding: 2rem;">
                        <i class="fas fa-inbox" style="font-size: 3rem; color: var(--text-tertiary); margin-bottom: 1rem; display: block;"></i>
                        <p style="color: var(--text-secondary);">Tidak ada tugas</p>
                    </div>
                `;
            }
        } else {
            // Update table rows
            if (emptyState && emptyState.parentElement) {
                // Replace empty state with table
                const tableHTML = `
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
                            ${assignments.map(a => `
                                <tr>
                                    <td><strong>${a.report_number}</strong></td>
                                    <td>${a.title.substring(0, 30)}</td>
                                    <td>${a.location_name}</td>
                                    <td><span class="badge badge-${getStatusClass(a.status)}">${getStatusText(a.status)}</span></td>
                                    <td><span class="badge badge-${getPriorityClass(a.priority)}">${getPriorityText(a.priority)}</span></td>
                                    <td>
                                        <a href="/SMARTFIX/public/index.php?page=maintenance-task&id=${a.report_id}" class="btn btn-sm btn-outline">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `;
                emptyState.parentElement.innerHTML = tableHTML;
            } else if (table) {
                // Just update existing table
                table.innerHTML = assignments.map(a => `
                    <tr>
                        <td><strong>${a.report_number}</strong></td>
                        <td>${a.title.substring(0, 30)}</td>
                        <td>${a.location_name}</td>
                        <td><span class="badge badge-${getStatusClass(a.status)}">${getStatusText(a.status)}</span></td>
                        <td><span class="badge badge-${getPriorityClass(a.priority)}">${getPriorityText(a.priority)}</span></td>
                        <td>
                            <a href="/SMARTFIX/public/index.php?page=maintenance-task&id=${a.report_id}" class="btn btn-sm btn-outline">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                `).join('');
            }
        }
    }

    function getStatusClass(status) {
        const map = {
            'processing': 'info',
            'in_repair': 'warning',
            'completed': 'success',
            'rejected': 'danger'
        };
        return map[status] || 'secondary';
    }

    function getStatusText(status) {
        const map = {
            'processing': 'Diproses',
            'in_repair': 'Perbaikan',
            'completed': 'Selesai',
            'rejected': 'Ditolak',
            'pending_verification': 'Menunggu'
        };
        return map[status] || status;
    }

    function getPriorityClass(priority) {
        const map = {
            'low': 'secondary',
            'medium': 'warning',
            'high': 'danger',
            'urgent': 'danger'
        };
        return map[priority] || 'secondary';
    }

    function getPriorityText(priority) {
        const map = {
            'low': 'Rendah',
            'medium': 'Sedang',
            'high': 'Tinggi',
            'urgent': 'Urgent'
        };
        return map[priority] || priority;
    }

    // Start polling when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initial check after 2 seconds
        setTimeout(checkForNewAssignments, 2000);
        
        // Then check every 5 seconds
        pollingInterval = setInterval(checkForNewAssignments, 5000);
    });

    // Stop polling when page unloads
    window.addEventListener('beforeunload', function() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }
    });
})();
</script>

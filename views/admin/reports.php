<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-list"></i> Kelola Laporan
    </h1>
    
    <!-- Filters -->
    <div style="margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
        <form style="display: flex; gap: 1rem; flex: 1;">
            <select class="form-control" name="status" onchange="this.form.submit()" style="max-width: 200px;">
                <option value="">-- Semua Status --</option>
                <option value="pending_verification" <?php echo $filters['status'] === 'pending_verification' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="processing" <?php echo $filters['status'] === 'processing' ? 'selected' : ''; ?>>Diproses</option>
                <option value="in_repair" <?php echo $filters['status'] === 'in_repair' ? 'selected' : ''; ?>>Perbaikan</option>
                <option value="completed" <?php echo $filters['status'] === 'completed' ? 'selected' : ''; ?>>Selesai</option>
            </select>
            
            <select class="form-control" name="priority" onchange="this.form.submit()" style="max-width: 200px;">
                <option value="">-- Semua Prioritas --</option>
                <option value="low" <?php echo $filters['priority'] === 'low' ? 'selected' : ''; ?>>Rendah</option>
                <option value="medium" <?php echo $filters['priority'] === 'medium' ? 'selected' : ''; ?>>Sedang</option>
                <option value="high" <?php echo $filters['priority'] === 'high' ? 'selected' : ''; ?>>Tinggi</option>
                <option value="urgent" <?php echo $filters['priority'] === 'urgent' ? 'selected' : ''; ?>>Urgent</option>
            </select>
        </form>
    </div>
    
    <!-- Reports Table -->
    <div class="card">
        <?php if (!empty($reports)): ?>
            <div class="table-responsive">
                <table class="table" style="font-size: 0.875rem;">
                    <thead>
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($report['report_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($report['title'], 0, 25)); ?></td>
                                <td><?php echo htmlspecialchars($report['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($report['location_name']); ?></td>
                                <td><?php echo \Utils\Helper::getStatusBadge($report['status']); ?></td>
                                <td><?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                        <?php if ($report['status'] === 'pending_verification'): ?>
                                            <button onclick="openAssignModal(<?php echo $report['id']; ?>)" 
                                                    class="btn btn-sm btn-success" title="Verifikasi & Assign">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button onclick="rejectReport(<?php echo $report['id']; ?>)" 
                                                    class="btn btn-sm btn-danger" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 2rem; text-align: center;">
                <p style="color: var(--text-secondary);">Tidak ada laporan dengan filter ini</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Assignment Modal -->
<div id="assignModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="width: 100%; max-width: 400px; margin: auto;">
        <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
            <h3 style="margin: 0;">
                <i class="fas fa-tasks"></i> Assign Laporan ke Petugas
            </h3>
        </div>
        <div style="padding: 1.5rem;">
            <div class="form-group">
                <label class="form-label required">Pilih Petugas Maintenance</label>
                <select id="staffSelect" class="form-control" required>
                    <option value="">-- Pilih Petugas --</option>
                </select>
            </div>
            <small style="color: var(--text-secondary);">
                Petugas dengan aktivitas lebih rendah akan lebih responsif dalam menangani laporan.
            </small>
        </div>
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); display: flex; gap: 1rem;">
            <button onclick="confirmAssign()" class="btn btn-primary" style="flex: 1;">
                <i class="fas fa-check"></i> Assign
            </button>
            <button onclick="closeAssignModal()" class="btn btn-secondary" style="flex: 1;">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
let currentReportId = null;

function openAssignModal(reportId) {
    currentReportId = reportId;
    const modal = document.getElementById('assignModal');
    modal.style.display = 'flex';
    
    // Load maintenance staff
    loadMaintenanceStaff();
}

function closeAssignModal() {
    document.getElementById('assignModal').style.display = 'none';
    currentReportId = null;
}

function loadMaintenanceStaff() {
    fetch('/SMARTFIX/public/index.php?page=get-maintenance-staff', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.staff) {
            const select = document.getElementById('staffSelect');
            select.innerHTML = '<option value="">-- Pilih Petugas --</option>';
            data.staff.forEach(member => {
                const option = document.createElement('option');
                option.value = member.id;
                option.textContent = `${member.name} (${member.active_count} tugas aktif)`;
                select.appendChild(option);
            });
        }
    });
}

function confirmAssign() {
    const staffId = document.getElementById('staffSelect').value;
    if (!staffId) {
        Utils.showNotification('Pilih petugas terlebih dahulu', 'warning');
        return;
    }
    
    const formData = new FormData();
    formData.append('report_id', currentReportId);
    formData.append('staff_id', staffId);
    formData.append('csrf_token', Utils.getCsrfToken());
    
    fetch('/SMARTFIX/public/index.php?page=assign-to-staff', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Utils.showNotification('Laporan berhasil diassign', 'success');
            closeAssignModal();
            setTimeout(() => location.reload(), 1500);
        } else {
            Utils.showNotification(data.message || 'Terjadi kesalahan', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Utils.showNotification('Terjadi kesalahan', 'danger');
    });
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAssignModal();
    }
});

// Close modal on outside click
document.getElementById('assignModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAssignModal();
    }
});
</script>

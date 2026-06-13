<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-wrench"></i> Detail Task
    </h1>
    
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Status</p>
                <div style="margin-top: 0.5rem;">
                    <?php echo \Utils\Helper::getStatusBadge($report['status']); ?>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Prioritas</p>
                <div style="margin-top: 0.5rem;">
                    <?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-4">
            <div class="card">
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Lokasi</p>
                <p style="margin: 0.5rem 0 0 0;"><?php echo htmlspecialchars($report['location_name']); ?></p>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0;"><?php echo htmlspecialchars($report['title']); ?></h3>
        </div>
        
        <div class="card-body">
            <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
            
            <?php if ($report['photo']): ?>
                <img src="/SMARTFIX/<?php echo UPLOADS_URL; ?>/reports/<?php echo htmlspecialchars($report['photo']); ?>" 
                     alt="Foto Kerusakan" style="max-width: 300px; border-radius: var(--radius-lg); margin-top: 1rem;">
            <?php endif; ?>
        </div>
        
        <div class="card-footer">
            <?php if ($report['status'] === 'processing'): ?>
                <button onclick="startRepair(<?php echo $report['id']; ?>)" class="btn btn-primary">
                    <i class="fas fa-tools"></i> Mulai Perbaikan
                </button>
            <?php elseif ($report['status'] === 'in_repair'): ?>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="form-label">Upload Foto Sebelum</label>
                            <input type="file" class="form-control" id="photo-before">
                            <button class="btn btn-sm btn-secondary mt-2">Upload</button>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="form-label">Upload Foto Sesudah</label>
                            <input type="file" class="form-control" id="photo-after">
                            <button class="btn btn-sm btn-secondary mt-2">Upload</button>
                        </div>
                    </div>
                </div>
                
                <div class="form-group mt-3">
                    <label for="notes" class="form-label">Catatan Perbaikan</label>
                    <textarea class="form-control" id="notes" rows="3"></textarea>
                </div>
                
                <button onclick="completeTask(<?php echo $report['id']; ?>)" class="btn btn-success">
                    <i class="fas fa-check"></i> Selesaikan Task
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="margin-top: 2rem;">
        <a href="/SMARTFIX/public/index.php?page=maintenance-dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

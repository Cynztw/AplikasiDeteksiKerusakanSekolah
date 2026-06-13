<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-eye"></i> Detail Laporan
    </h1>
    
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-4"><div class="card">
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Status</p>
            <div style="margin-top: 0.5rem;">
                <?php echo \Utils\Helper::getStatusBadge($report['status']); ?>
            </div>
        </div>
        
        <div class="card">
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Prioritas</p>
            <div style="margin-top: 0.5rem;">
                <?php echo \Utils\Helper::getPriorityBadge($report['priority']); ?>
            </div>
        </div>
        
        <div class="card">
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Dibuat</p>
            <p style="margin: 0.5rem 0 0 0;"><?php echo \Utils\Helper::formatDateTime($report['created_at']); ?></p>
        </div></div></div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0;"><?php echo htmlspecialchars($report['title']); ?></h3>
        </div>
        
        <div class="card-body">
            <div class="row g-3" style="margin-bottom: 2rem;">
                <div class="col-12 col-sm-6">
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">No. Laporan</p>
                    <p style="margin: 0.5rem 0 0 0; font-weight: 600;"><?php echo htmlspecialchars($report['report_number']); ?></p>
                </div>
                
                <div class="col-12 col-sm-6">
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Pelapor</p>
                    <p style="margin: 0.5rem 0 0 0; font-weight: 600;"><?php echo htmlspecialchars($report['user_name']); ?></p>
                </div>
                
                <div class="col-12 col-sm-6">
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Lokasi</p>
                    <p style="margin: 0.5rem 0 0 0; font-weight: 600;"><?php echo htmlspecialchars($report['location_name']); ?></p>
                </div>
                
                <div class="col-12 col-sm-6">
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Kategori</p>
                    <p style="margin: 0.5rem 0 0 0; font-weight: 600;"><?php echo htmlspecialchars($report['category_name']); ?></p>
                </div>
            </div>
            
            <hr style="border: none; border-top: 1px solid var(--border-color); margin: 2rem 0;">
            
            <h4>Deskripsi</h4>
            <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
            
            <?php if ($report['photo']): ?>
                <hr style="border: none; border-top: 1px solid var(--border-color); margin: 2rem 0;">
                <h4>Foto Kerusakan</h4>
                <img src="/SMARTFIX/<?php echo UPLOADS_URL; ?>/reports/<?php echo htmlspecialchars($report['photo']); ?>" 
                     alt="Foto Kerusakan" style="max-width: 400px; border-radius: var(--radius-lg);">
            <?php endif; ?>
            
            <?php if ($evidence && ($evidence['photo_before'] || $evidence['photo_after'])): ?>
                <hr style="border: none; border-top: 1px solid var(--border-color); margin: 2rem 0;">
                <h4>Bukti Perbaikan</h4>
                
                <div class="row g-3" style="margin-top: 1rem;">
                    <?php if ($evidence['photo_before']): ?>
                        <div class="col-12 col-md-6">
                            <p style="color: var(--text-secondary); margin-bottom: 0.5rem;"><strong>Sebelum Perbaikan</strong></p>
                            <img src="/SMARTFIX/<?php echo UPLOADS_URL; ?>/evidence/<?php echo htmlspecialchars($evidence['photo_before']); ?>" 
                                 alt="Foto Sebelum" style="width: 100%; border-radius: var(--radius-lg);">
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($evidence['photo_after']): ?>
                        <div class="col-12 col-md-6">
                            <p style="color: var(--text-secondary); margin-bottom: 0.5rem;"><strong>Sesudah Perbaikan</strong></p>
                            <img src="/SMARTFIX/<?php echo UPLOADS_URL; ?>/evidence/<?php echo htmlspecialchars($evidence['photo_after']); ?>" 
                                 alt="Foto Sesudah" style="width: 100%; border-radius: var(--radius-lg);">
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($evidence['notes']): ?>
                    <p style="margin-top: 1rem; padding: 1rem; background: var(--bg-tertiary); border-radius: var(--radius-md);">
                        <strong>Catatan Perbaikan:</strong><br>
                        <?php echo nl2br(htmlspecialchars($evidence['notes'])); ?>
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <?php if ($report['status'] === 'completed' && !$rating): ?>
            <div class="card-footer">
                <h4>Berikan Rating</h4>
                <form id="rating-form-<?php echo $report['id']; ?>">
                    <div class="form-group">
                        <label for="rating_<?php echo $report['id']; ?>" class="form-label required">Rating</label>
                        <select class="form-control" id="rating_<?php echo $report['id']; ?>" name="rating">
                            <option value="">-- Pilih Rating --</option>
                            <option value="5">⭐⭐⭐⭐⭐ Sangat Memuaskan</option>
                            <option value="4">⭐⭐⭐⭐ Memuaskan</option>
                            <option value="3">⭐⭐⭐ Cukup</option>
                            <option value="2">⭐⭐ Kurang</option>
                            <option value="1">⭐ Sangat Kurang</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="comment_<?php echo $report['id']; ?>" class="form-label">Komentar</label>
                        <textarea class="form-control" id="comment_<?php echo $report['id']; ?>" name="comment" rows="3"></textarea>
                    </div>
                    
                    <button type="button" onclick="submitRating(<?php echo $report['id']; ?>)" class="btn btn-primary">
                        <i class="fas fa-star"></i> Kirim Rating
                    </button>
                </form>
            </div>
        <?php elseif ($rating): ?>
            <div class="card-footer">
                <h4>Rating Anda</h4>
                <div style="display: flex; gap: 1rem;">
                    <div>
                        <span style="font-size: 1.5rem;">
                            <?php echo str_repeat('⭐', $rating['rating']); ?>
                        </span>
                    </div>
                    <div>
                        <?php if ($rating['comment']): ?>
                            <p style="margin: 0;"><?php echo htmlspecialchars($rating['comment']); ?></p>
                        <?php endif; ?>
                        <small style="color: var(--text-tertiary);">
                            <?php echo \Utils\Helper::formatDate($rating['created_at']); ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div style="margin-top: 2rem;">
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

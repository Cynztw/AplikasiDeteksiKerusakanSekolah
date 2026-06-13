<div>
    <div style="margin-bottom: 2rem;">
        <a href="/SMARTFIX/public/index.php?page=admin-staff" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div style="padding: var(--spacing-lg);">
            <h2 style="margin-bottom: 2rem;">
                <i class="fas fa-user-edit"></i> Edit Staff
            </h2>

            <form id="editStaffForm" method="POST" action="/SMARTFIX/public/index.php?page=update-staff">
                <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
                <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                        <i class="fas fa-user"></i> Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?php echo htmlspecialchars($staff['name']); ?>" 
                           required style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem;">
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="nip" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                        <i class="fas fa-id-card"></i> NIP (Nomor Induk Pegawai)
                    </label>
                    <input type="text" id="nip" name="nip" class="form-control" 
                           value="<?php echo htmlspecialchars($staff['nip'] ?? ''); ?>" 
                           style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem;">
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?php echo htmlspecialchars($staff['email']); ?>" 
                           required style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem;">
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">
                        <i class="fas fa-phone"></i> Nomor HP
                    </label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           value="<?php echo htmlspecialchars($staff['phone'] ?? ''); ?>" 
                           style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 0.375rem;">
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" id="is_active" 
                               <?php echo $staff['is_active'] ? 'checked' : ''; ?> 
                               style="cursor: pointer;">
                        <span style="font-weight: 500;">
                            <i class="fas fa-check-circle"></i> Status Aktif
                        </span>
                    </label>
                </div>

                <div style="display: flex; gap: 1rem; flex-direction: column;">
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/SMARTFIX/public/index.php?page=admin-staff" class="btn btn-outline-secondary" style="padding: 0.75rem 1.5rem; text-align: center;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('editStaffForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const button = this.querySelector('button[type="submit"]');
    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        button.disabled = false;
        button.innerHTML = originalText;
        
        if (data.success) {
            alert('✅ ' + data.message);
            window.location.href = '/SMARTFIX/public/index.php?page=admin-staff';
        } else {
            alert('❌ ' + (data.message || 'Terjadi kesalahan'));
        }
    })
    .catch(error => {
        button.disabled = false;
        button.innerHTML = originalText;
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan jaringan');
    });
});
</script>

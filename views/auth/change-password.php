<div style="max-width: 800px;">
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-lock"></i> Ganti Password
    </h1>
    
    <div class="card">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="old_password" class="form-label required">Password Lama</label>
                <input type="password" class="form-control" id="old_password" name="old_password" required>
            </div>
            
            <div class="form-group">
                <label for="new_password" class="form-label required">Password Baru</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            
            <div class="form-group">
                <label for="new_password_confirm" class="form-label required">Konfirmasi Password Baru</label>
                <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm" required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>

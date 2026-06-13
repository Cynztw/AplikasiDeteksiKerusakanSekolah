<div style="width: 100%; max-width: 450px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Login Akun</h2>
        <p style="color: var(--text-secondary); margin: 0; font-size: 0.875rem;">Masukkan kredensial Anda untuk melanjutkan</p>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 style="margin: 0;">Login Akun</h3>
        </div>
        
        <form method="POST" class="mt-3">
            <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="email" class="form-label required">Email</label>
                <input type="email" class="form-control" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label required">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block w-100 mt-3">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <hr style="margin: 1.5rem 0;">
        
        <div style="text-align: center; color: var(--text-secondary);">
            <p style="margin: 0;">Belum memiliki akun?</p>
            <a href="/SMARTFIX/public/index.php?page=register" class="btn btn-outline btn-sm mt-2">
                Daftar Sekarang
            </a>
        </div>
    </div>
    
    <!-- Demo Credentials -->
    <div class="card mt-3" style="background: var(--bg-tertiary); border: none;">
        <div class="card-body">
            <p style="font-size: 0.875rem; margin-bottom: 0.5rem;"><strong>Demo Login:</strong></p>
            <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.875rem;">
                <li><strong>Admin:</strong> admin@smartfix.local / admin123</li>
                <li><strong>Siswa:</strong> budi@smartfix.local / student123</li>
                <li><strong>Petugas:</strong> teknisi.listrik@smartfix.local / maint123</li>
            </ul>
        </div>
    </div>
</div>

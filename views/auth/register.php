<div style="width: 100%; max-width: 500px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Daftar Akun</h2>
        <p style="color: var(--text-secondary); margin: 0; font-size: 0.875rem;">Buat akun SMARTFIX Anda sekarang</p>
    </div>
    
    <div class="card">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
            
            <div class="form-group">
                <label for="nisn" class="form-label required">NISN</label>
                <input type="text" class="form-control" id="nisn" name="nisn" required 
                       value="<?php echo htmlspecialchars($form['nisn'] ?? ''); ?>">
                <small class="form-text">Nomor Induk Siswa Nasional</small>
            </div>
            
            <div class="form-group">
                <label for="name" class="form-label required">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" required 
                       value="<?php echo htmlspecialchars($form['name'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label required">Email</label>
                <input type="email" class="form-control" id="email" name="email" required 
                       value="<?php echo htmlspecialchars($form['email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="class" class="form-label required">Kelas</label>
                <input type="text" class="form-control" id="class" name="class" placeholder="X-1" required 
                       value="<?php echo htmlspecialchars($form['class'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label required">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <small class="form-text">Minimal 6 karakter</small>
            </div>
            
            <div class="form-group">
                <label for="password_confirm" class="form-label required">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-user-check"></i> Daftar
            </button>
        </form>
        
        <hr style="margin: 1.5rem 0;">
        
        <div style="text-align: center; color: var(--text-secondary);">
            <p style="margin: 0;">Sudah memiliki akun?</p>
            <a href="/SMARTFIX/public/index.php?page=login" class="btn btn-outline btn-sm mt-2">
                Login
            </a>
        </div>
    </div>
</div>

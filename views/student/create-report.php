<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-plus-circle"></i> Buat Laporan Kerusakan
    </h1>
    
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo \Utils\Security::generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="location_id" class="form-label required">Lokasi Kerusakan</label>
                        <select class="form-control" id="location_id" name="location_id" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?php echo $location['id']; ?>">
                                    <?php echo htmlspecialchars($location['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="category_id" class="form-label required">Kategori</label>
                        <select class="form-control" id="category_id" name="category_id" onchange="onCategoryChange()" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="subcategory_id" class="form-label required">Subkategori</label>
                        <select class="form-control" id="subcategory_id" name="subcategory_id" required>
                            <option value="">-- Pilih Subkategori --</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="title" class="form-label required">Judul Kerusakan</label>
                <input type="text" class="form-control" id="title" name="title" required 
                       placeholder="Misalnya: Lampu Kelas X-1 Tidak Menyala">
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label required">Deskripsi Detail</label>
                <textarea class="form-control" id="description" name="description" rows="5" required 
                          placeholder="Jelaskan detail kerusakan, kondisi terkini, dan dampaknya..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="photo" class="form-label">Foto Kerusakan</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <small class="form-text">Format: JPG, PNG, GIF, WebP (Maks 10MB)</small>
            </div>
            
            <div class="row">
                <div class="col-12 col-sm-6">
                    <button type="submit" class="btn btn-primary btn-block" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> <span class="d-none d-sm-inline">Kirim Laporan</span><span class="d-sm-none">Kirim</span>
                    </button>
                </div>
                <div class="col-12 col-sm-6">
                    <a href="/SMARTFIX/public/index.php?page=dashboard" class="btn btn-secondary btn-block" style="width: 100%;">
                        <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Batal</span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

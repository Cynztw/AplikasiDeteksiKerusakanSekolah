<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-tags"></i> Kelola Kategori
    </h1>
    
    <div class="row g-3" style="margin-bottom: 2rem;">
        <div class="col-12 col-md-6"><div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">Kategori</h3>
            </div>
            <table class="table">
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                <br>
                                <small style="color: var(--text-tertiary);"><?php echo htmlspecialchars($category['code']); ?></small>
                            </td>
                            <td style="text-align: right;">
                                <button class="btn btn-sm btn-outline">Edit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
        
        <div class="col-12 col-md-6"><div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">Subkategori</h3>
            </div>
            <table class="table" style="font-size: 0.875rem;">
                <tbody>
                    <?php foreach ($subcategories as $sub): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($sub['name']); ?>
                                <br>
                                <small style="color: var(--text-tertiary);"><?php echo htmlspecialchars($sub['category_name']); ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>

<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-building"></i> Kelola Lokasi
    </h1>
    
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0;">Daftar Lokasi</h3>
                <button class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah Lokasi
                </button>
            </div>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Lokasi</th>
                    <th>Lantai</th>
                    <th>Jumlah Kerusakan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($locations as $location): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($location['name']); ?></strong></td>
                        <td><?php echo $location['floor']; ?></td>
                        <td><span class="badge badge-primary">0</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline">Edit</button>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

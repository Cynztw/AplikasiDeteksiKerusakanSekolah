<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-users"></i> Kelola Staff Maintenance
    </h1>
    
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff as $person): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($person['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($person['nip'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($person['email']); ?></td>
                        <td><?php echo htmlspecialchars($person['phone'] ?? '-'); ?></td>
                        <td>
                            <?php echo $person['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>'; ?>
                        </td>
                        <td>
                            <a href="/SMARTFIX/public/index.php?page=admin-edit-staff&id=<?php echo $person['id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

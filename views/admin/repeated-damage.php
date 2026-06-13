<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-exclamation-triangle"></i> Kerusakan Berulang
    </h1>
    
    <div class="card">
        <?php if (!empty($repeatedDamage)): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th>Jumlah Kerusakan</th>
                        <th>Risiko</th>
                        <th>Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($repeatedDamage as $damage): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($damage['name']); ?></strong></td>
                            <td><?php echo $damage['damage_count']; ?> laporan</td>
                            <td>
                                <span class="badge badge-<?php echo $damage['risk_level'] === 'CRITICAL' ? 'danger' : ($damage['risk_level'] === 'HIGH' ? 'warning' : 'info'); ?>">
                                    <?php echo $damage['risk_level']; ?>
                                </span>
                            </td>
                            <td>
                                <small style="color: var(--text-secondary);">
                                    Fasilitas ini mengalami kerusakan berulang dan memerlukan evaluasi atau penggantian permanen.
                                </small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 2rem; text-align: center;">
                <p style="color: var(--text-secondary);">Tidak ada kerusakan berulang</p>
            </div>
        <?php endif; ?>
    </div>
</div>

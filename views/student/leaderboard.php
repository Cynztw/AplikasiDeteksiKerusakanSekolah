<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-trophy"></i> Leaderboard Kontributor
    </h1>
    
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">Ranking</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th style="width: 100px;">Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leaderboard as $index => $user): ?>
                    <tr <?php echo $index === 0 ? 'style="background: var(--color-warning-light);"' : ''; ?>>
                        <td>
                            <strong>
                                <?php if ($index === 0): ?>
                                    🥇
                                <?php elseif ($index === 1): ?>
                                    🥈
                                <?php elseif ($index === 2): ?>
                                    🥉
                                <?php else: ?>
                                    <?php echo $index + 1; ?>
                                <?php endif; ?>
                            </strong>
                        </td>
                        <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['nisn'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($user['class'] ?? '-'); ?></td>
                        <td><span class="badge badge-primary"><?php echo $user['total_points']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

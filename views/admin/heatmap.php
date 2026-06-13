<div>
    <h1 style="margin-bottom: 2rem;">
        <i class="fas fa-map"></i> Heatmap Kerusakan
    </h1>
    
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Lokasi</th>
                    <th>Jumlah Kerusakan</th>
                    <th>Tingkat Risiko</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($heatmapData as $location): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($location['name']); ?></strong></td>
                        <td>
                            <span class="badge badge-primary"><?php echo $location['damage_count']; ?></span>
                        </td>
                        <td>
                            <?php 
                            if ($location['damage_count'] >= 10) {
                                echo '<span class="badge badge-danger">CRITICAL</span>';
                            } elseif ($location['damage_count'] >= 5) {
                                echo '<span class="badge badge-warning">HIGH</span>';
                            } else {
                                echo '<span class="badge badge-success">LOW</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

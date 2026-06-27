<?php
$pageTitle = 'Dashboard';
$pageIcon = 'fas fa-chart-pie';
require_once 'includes/header.php';

// Statistik
$totalMotor = $conn->query("SELECT COUNT(*) FROM pembelian_motor")->fetchColumn();
$totalHarga = $conn->query("SELECT COALESCE(SUM(harga), 0) FROM pembelian_motor")->fetchColumn();
$totalCash = $conn->query("SELECT COUNT(*) FROM pembelian_motor WHERE metode_pembayaran = 'Cash'")->fetchColumn();
$totalKredit = $conn->query("SELECT COUNT(*) FROM pembelian_motor WHERE metode_pembayaran = 'Kredit'")->fetchColumn();

// Data terbaru (5 terakhir)
$latest = $conn->query("SELECT * FROM pembelian_motor ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Data per merk
$merkData = $conn->query("SELECT merk, COUNT(*) as total FROM pembelian_motor GROUP BY merk ORDER BY total DESC")->fetchAll();
?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-1">
            <div class="stat-icon">
                <i class="fas fa-motorcycle"></i>
            </div>
            <div class="stat-value"><?= $totalMotor ?></div>
            <div class="stat-label">Total Pembelian Motor</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-2">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value" style="font-size: 1.3rem;"><?= formatRupiah($totalHarga) ?></div>
            <div class="stat-label">Total Nilai Pembelian</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-3">
            <div class="stat-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-value"><?= $totalCash ?></div>
            <div class="stat-label">Pembelian Cash</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-4">
            <div class="stat-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <div class="stat-value"><?= $totalKredit ?></div>
            <div class="stat-label">Pembelian Kredit</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Data Terbaru -->
    <div class="col-lg-8">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="fas fa-clock"></i> Pembelian Terbaru</h5>
                <a href="data.php" class="btn btn-primary-custom btn-sm" style="padding: 8px 16px; font-size: 0.8rem;">
                    <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                </a>
            </div>
            <div class="data-card-body p-0">
                <?php if (count($latest) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Motor</th>
                                <th>Merk</th>
                                <th>Harga</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latest as $row): ?>
                            <tr>
                                <td><code style="color: var(--primary-light); background: rgba(99,102,241,0.1); padding: 3px 8px; border-radius: 6px;"><?= htmlspecialchars($row['kode_pembelian']) ?></code></td>
                                <td><strong><?= htmlspecialchars($row['nama_motor']) ?></strong></td>
                                <td>
                                    <?php
                                    $merkClass = strtolower($row['merk']);
                                    $badgeClass = in_array($merkClass, ['honda','yamaha','suzuki','kawasaki']) ? "badge-$merkClass" : 'badge-other';
                                    ?>
                                    <span class="badge-merk <?= $badgeClass ?>"><?= htmlspecialchars($row['merk']) ?></span>
                                </td>
                                <td class="harga-text"><?= formatRupiah($row['harga']) ?></td>
                                <td><?= formatTanggal($row['tanggal_pembelian']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5>Belum Ada Data</h5>
                    <p>Silakan tambahkan data pembelian motor pertama Anda.</p>
                    <a href="tambah.php" class="btn btn-primary-custom mt-3">
                        <i class="fas fa-plus me-2"></i>Tambah Data
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Statistik per Merk -->
    <div class="col-lg-4">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="fas fa-chart-bar"></i> Statistik Merk</h5>
            </div>
            <div class="data-card-body">
                <?php if (count($merkData) > 0): ?>
                    <?php foreach ($merkData as $merk): ?>
                    <?php
                        $percentage = $totalMotor > 0 ? round(($merk['total'] / $totalMotor) * 100) : 0;
                        $merkLower = strtolower($merk['merk']);
                        $barColors = [
                            'honda' => '#ef4444',
                            'yamaha' => '#3b82f6',
                            'suzuki' => '#f59e0b',
                            'kawasaki' => '#10b981',
                        ];
                        $barColor = $barColors[$merkLower] ?? '#8b5cf6';
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="font-weight: 600; font-size: 0.85rem;"><?= htmlspecialchars($merk['merk']) ?></span>
                            <span style="font-size: 0.8rem; color: #94a3b8;"><?= $merk['total'] ?> unit (<?= $percentage ?>%)</span>
                        </div>
                        <div style="height: 8px; background: rgba(15,23,42,0.5); border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?= $percentage ?>%; background: <?= $barColor ?>; border-radius: 4px; transition: width 1s ease;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="padding: 30px 10px;">
                        <i class="fas fa-chart-bar" style="font-size: 2rem;"></i>
                        <p class="mt-2" style="font-size: 0.85rem;">Belum ada data statistik</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

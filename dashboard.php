<?php
$pageTitle = 'Dashboard';
$pageIcon = 'fas fa-chart-pie';
require_once 'includes/header.php';

// Statistik
$totalAtk = $conn->query("SELECT COUNT(*) FROM pengadaan_atk")->fetchColumn();
$totalHarga = $conn->query("SELECT COALESCE(SUM(harga), 0) FROM pengadaan_atk")->fetchColumn();
$totalTunai = $conn->query("SELECT COUNT(*) FROM pengadaan_atk WHERE metode_pembayaran = 'Tunai'")->fetchColumn();
$totalTransfer = $conn->query("SELECT COUNT(*) FROM pengadaan_atk WHERE metode_pembayaran = 'Transfer'")->fetchColumn();

// Data terbaru (5 terakhir)
$latest = $conn->query("SELECT * FROM pengadaan_atk ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Data per kategori
$kategoriData = $conn->query("SELECT kategori, COUNT(*) as total FROM pengadaan_atk GROUP BY kategori ORDER BY total DESC")->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-1">
            <div class="stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-value"><?= $totalAtk ?></div>
            <div class="stat-label">Total Pengadaan ATK</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-2">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value" style="font-size: 1.3rem;"><?= formatRupiah($totalHarga) ?></div>
            <div class="stat-label">Total Nilai Pengadaan</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-3">
            <div class="stat-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-value"><?= $totalTunai ?></div>
            <div class="stat-label">Pembayaran Tunai</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card gradient-4">
            <div class="stat-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <div class="stat-value"><?= $totalTransfer ?></div>
            <div class="stat-label">Pembayaran Transfer</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="fas fa-clock"></i> Pengadaan Terbaru</h5>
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
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latest as $row): ?>
                                    <tr>
                                        <td><code style="color: var(--primary-light); background: rgba(99,102,241,0.1); padding: 3px 8px; border-radius: 6px;"><?= htmlspecialchars($row['kode_pengadaan']) ?></code></td>
                                        <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
                                        <td>
                                            <span class="badge-merk badge-other"><?= htmlspecialchars($row['kategori']) ?></span>
                                        </td>
                                        <td class="harga-text"><?= formatRupiah($row['harga']) ?></td>
                                        <td><?= formatTanggal($row['tanggal_pengadaan']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>Belum Ada Data</h5>
                        <p>Silakan tambahkan data pengadaan ATK pertama Anda.</p>
                        <a href="tambah.php" class="btn btn-primary-custom mt-3">
                            <i class="fas fa-plus me-2"></i>Tambah Data
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="fas fa-chart-bar"></i> Statistik Kategori</h5>
            </div>
            <div class="data-card-body">
                <?php if (count($kategoriData) > 0): ?>
                    <?php foreach ($kategoriData as $kategori): ?>
                        <?php
                        $percentage = $totalAtk > 0 ? round(($kategori['total'] / $totalAtk) * 100) : 0;
                        $barColor = '#eaa70a';
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span style="font-weight: 600; font-size: 0.85rem;"><?= htmlspecialchars($kategori['kategori']) ?></span>
                                <span style="font-size: 0.8rem; color: #94a3b8;"><?= $kategori['total'] ?> item (<?= $percentage ?>%)</span>
                            </div>
                            <div style="height: 8px; background: rgba(249, 250, 253, 0.5); border-radius: 4px; overflow: hidden;">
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
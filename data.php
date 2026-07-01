<?php
$pageTitle = 'Data Pengadaan ATK';
$pageIcon = 'fas fa-boxes';

require_once 'config/database.php';

// Search & Filter
$search = $_GET['search'] ?? '';
$filterKategori = $_GET['kategori'] ?? '';
$filterSatuan = $_GET['satuan'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build query
$where = [];
$params = [];

if ($search) {
    $where[] = "(kode_pengadaan LIKE ? OR nama_barang LIKE ? OR kategori LIKE ? OR keterangan LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if ($filterKategori) {
    $where[] = "kategori = ?";
    $params[] = $filterKategori;
}

if ($filterSatuan) {
    $where[] = "satuan = ?";
    $params[] = $filterSatuan;
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countStmt = $conn->prepare("SELECT COUNT(*) FROM pengadaan_atk $whereClause");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

// Fetch data
$stmt = $conn->prepare("SELECT * FROM pengadaan_atk $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$data = $stmt->fetchAll();

// Fetch distinct categories and units for filter
$kategoris = $conn->query("SELECT DISTINCT kategori FROM pengadaan_atk ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
$satuans = $conn->query("SELECT DISTINCT satuan FROM pengadaan_atk ORDER BY satuan")->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php';
?>

<div class="data-card">
    <div class="data-card-header">
        <h5><i class="fas fa-list"></i> Daftar Pengadaan ATK</h5>
        <a href="tambah.php" class="btn btn-success-custom">
            <i class="fas fa-plus me-2"></i>Tambah Data
        </a>
    </div>

    <div class="data-card-body">
        <form method="GET" class="search-bar mb-4">
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" name="search" id="search-input"
                    placeholder="Cari ATK..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select class="form-select" name="kategori" id="filter-kategori">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategoris as $k): ?>
                    <option value="<?= htmlspecialchars($k) ?>" <?= $filterKategori === $k ? 'selected' : '' ?>><?= htmlspecialchars($k) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select" name="satuan" id="filter-satuan">
                <option value="">Semua Satuan</option>
                <?php foreach ($satuans as $s): ?>
                    <option value="<?= htmlspecialchars($s) ?>" <?= $filterSatuan === $s ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary-custom" id="btn-filter" style="padding: 10px 20px;">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <?php if ($search || $filterKategori || $filterSatuan): ?>
                <a href="data.php" class="btn btn-danger-custom" id="btn-reset" style="padding: 10px 20px;">
                    <i class="fas fa-times me-1"></i> Reset
                </a>
            <?php endif; ?>
        </form>

        <div class="mb-3" style="font-size: 0.85rem; color: #94a3b8;">
            Menampilkan <?= count($data) ?> dari <?= $totalRows ?> data
        </div>

        <?php if (count($data) > 0): ?>
            <div class="table-responsive">
                <table class="table table-custom" id="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Tgl Pengadaan</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td><?= $offset + $i + 1 ?></td>
                                <td>
                                    <?php if ($row['gambar'] && file_exists('uploads/' . $row['gambar'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="motor-img" alt="<?= htmlspecialchars($row['nama_barang']) ?>">
                                    <?php else: ?>
                                        <div class="no-data-img"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td><code style="color: var(--primary-light); background: rgba(99,102,241,0.1); padding: 3px 8px; border-radius: 6px;"><?= htmlspecialchars($row['kode_pengadaan']) ?></code></td>
                                <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
                                <td><span class="badge-merk badge-other"><?= htmlspecialchars($row['kategori']) ?></span></td>
                                <td><?= htmlspecialchars($row['satuan']) ?></td>
                                <td><?= (int)$row['jumlah'] ?></td>
                                <td class="harga-text"><?= formatRupiah($row['harga']) ?></td>
                                <td style="white-space: nowrap;"><?= formatTanggal($row['tanggal_pengadaan']) ?></td>
                                <td>
                                    <span class="badge-merk <?= $row['metode_pembayaran'] === 'Tunai' ? 'badge-cash' : 'badge-kredit' ?>">
                                        <?= htmlspecialchars($row['metode_pembayaran']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-info-custom" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id'] ?>" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning-custom" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger-custom" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($row['nama_barang']) ?>?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="detailModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-boxes me-2" style="color: var(--primary-light);"></i>
                                                Detail - <?= htmlspecialchars($row['nama_barang']) ?>
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-5 mb-3">
                                                    <?php if ($row['gambar'] && file_exists('uploads/' . $row['gambar'])): ?>
                                                        <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="detail-img" alt="<?= htmlspecialchars($row['nama_barang']) ?>">
                                                    <?php else: ?>
                                                        <div class="detail-img d-flex align-items-center justify-content-center" style="background: var(--dark-3); height: 250px;">
                                                            <div class="text-center" style="color: #475569;">
                                                                <i class="fas fa-image" style="font-size: 3rem;"></i>
                                                                <p class="mt-2 mb-0">Tidak ada gambar</p>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-7">
                                                    <table class="table detail-table mb-0">
                                                        <tr>
                                                            <td>Kode Pengadaan</td>
                                                            <td><strong><?= htmlspecialchars($row['kode_pengadaan']) ?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nama Barang</td>
                                                            <td><strong><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Kategori</td>
                                                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Satuan</td>
                                                            <td><?= htmlspecialchars($row['satuan']) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jumlah</td>
                                                            <td><?= (int)$row['jumlah'] ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Harga</td>
                                                            <td class="harga-text" style="font-size: 1rem;"><?= formatRupiah($row['harga']) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Tgl Pengadaan</td>
                                                            <td><?= formatTanggal($row['tanggal_pengadaan']) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Metode Bayar</td>
                                                            <td>
                                                                <span class="badge-merk <?= $row['metode_pembayaran'] === 'Tunai' ? 'badge-cash' : 'badge-kredit' ?>">
                                                                    <?= htmlspecialchars($row['metode_pembayaran']) ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Keterangan</td>
                                                            <td><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning-custom">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-danger-custom" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i> Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&kategori=<?= urlencode($filterKategori) ?>&satuan=<?= urlencode($filterSatuan) ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&kategori=<?= urlencode($filterKategori) ?>&satuan=<?= urlencode($filterSatuan) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&kategori=<?= urlencode($filterKategori) ?>&satuan=<?= urlencode($filterSatuan) ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h5>Data Tidak Ditemukan</h5>
                <p>Tidak ada data yang cocok dengan pencarian Anda.</p>
                <a href="data.php" class="btn btn-primary-custom mt-3">
                    <i class="fas fa-refresh me-2"></i>Reset Filter
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
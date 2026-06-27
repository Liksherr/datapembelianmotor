<?php
$pageTitle = 'Data Pembelian Motor';
$pageIcon = 'fas fa-motorcycle';

require_once 'config/database.php';

// Search & Filter
$search = $_GET['search'] ?? '';
$filterMerk = $_GET['merk'] ?? '';
$filterTipe = $_GET['tipe'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build query
$where = [];
$params = [];

if ($search) {
    $where[] = "(kode_pembelian LIKE ? OR nama_motor LIKE ? OR warna LIKE ? OR keterangan LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if ($filterMerk) {
    $where[] = "merk = ?";
    $params[] = $filterMerk;
}

if ($filterTipe) {
    $where[] = "tipe = ?";
    $params[] = $filterTipe;
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countStmt = $conn->prepare("SELECT COUNT(*) FROM pembelian_motor $whereClause");
$countStmt->execute($params);
$totalRows = $countStmt->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

// Fetch data
$stmt = $conn->prepare("SELECT * FROM pembelian_motor $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$data = $stmt->fetchAll();

// Fetch distinct merks and tipes for filter
$merks = $conn->query("SELECT DISTINCT merk FROM pembelian_motor ORDER BY merk")->fetchAll(PDO::FETCH_COLUMN);
$tipes = $conn->query("SELECT DISTINCT tipe FROM pembelian_motor ORDER BY tipe")->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php';
?>

<div class="data-card">
    <div class="data-card-header">
        <h5><i class="fas fa-list"></i> Daftar Pembelian Motor</h5>
        <a href="tambah.php" class="btn btn-success-custom">
            <i class="fas fa-plus me-2"></i>Tambah Data
        </a>
    </div>
    
    <div class="data-card-body">
        <!-- Search & Filter Bar -->
        <form method="GET" class="search-bar mb-4">
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" name="search" id="search-input"
                       placeholder="Cari motor..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select class="form-select" name="merk" id="filter-merk">
                <option value="">Semua Merk</option>
                <?php foreach ($merks as $m): ?>
                    <option value="<?= htmlspecialchars($m) ?>" <?= $filterMerk === $m ? 'selected' : '' ?>><?= htmlspecialchars($m) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select" name="tipe" id="filter-tipe">
                <option value="">Semua Tipe</option>
                <?php foreach ($tipes as $t): ?>
                    <option value="<?= htmlspecialchars($t) ?>" <?= $filterTipe === $t ? 'selected' : '' ?>><?= htmlspecialchars($t) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary-custom" id="btn-filter" style="padding: 10px 20px;">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <?php if ($search || $filterMerk || $filterTipe): ?>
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
                        <th>Nama Motor</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Warna</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Tgl Pembelian</th>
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
                                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="motor-img" alt="<?= htmlspecialchars($row['nama_motor']) ?>">
                            <?php else: ?>
                                <div class="no-data-img"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><code style="color: var(--primary-light); background: rgba(99,102,241,0.1); padding: 3px 8px; border-radius: 6px;"><?= htmlspecialchars($row['kode_pembelian']) ?></code></td>
                        <td><strong><?= htmlspecialchars($row['nama_motor']) ?></strong></td>
                        <td>
                            <?php
                            $merkClass = strtolower($row['merk']);
                            $badgeClass = in_array($merkClass, ['honda','yamaha','suzuki','kawasaki']) ? "badge-$merkClass" : 'badge-other';
                            ?>
                            <span class="badge-merk <?= $badgeClass ?>"><?= htmlspecialchars($row['merk']) ?></span>
                        </td>
                        <td>
                            <?php
                            $tipeClass = strtolower($row['tipe']);
                            $tipeBadge = in_array($tipeClass, ['sport','matic','bebek']) ? "badge-$tipeClass" : 'badge-sport';
                            ?>
                            <span class="badge-tipe <?= $tipeBadge ?>"><?= htmlspecialchars($row['tipe']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['warna']) ?></td>
                        <td><?= $row['tahun_pembuatan'] ?></td>
                        <td class="harga-text"><?= formatRupiah($row['harga']) ?></td>
                        <td style="white-space: nowrap;"><?= formatTanggal($row['tanggal_pembelian']) ?></td>
                        <td>
                            <span class="badge-merk <?= $row['metode_pembayaran'] === 'Cash' ? 'badge-cash' : 'badge-kredit' ?>">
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
                                   onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($row['nama_motor']) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Detail Modal -->
                    <div class="modal fade" id="detailModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-motorcycle me-2" style="color: var(--primary-light);"></i>
                                        Detail - <?= htmlspecialchars($row['nama_motor']) ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-5 mb-3">
                                            <?php if ($row['gambar'] && file_exists('uploads/' . $row['gambar'])): ?>
                                                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="detail-img" alt="<?= htmlspecialchars($row['nama_motor']) ?>">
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
                                                    <td>Kode Pembelian</td>
                                                    <td><strong><?= htmlspecialchars($row['kode_pembelian']) ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Nama Motor</td>
                                                    <td><strong><?= htmlspecialchars($row['nama_motor']) ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Merk</td>
                                                    <td><?= htmlspecialchars($row['merk']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Tipe</td>
                                                    <td><?= htmlspecialchars($row['tipe']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Warna</td>
                                                    <td><?= htmlspecialchars($row['warna']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Tahun Pembuatan</td>
                                                    <td><?= $row['tahun_pembuatan'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Harga</td>
                                                    <td class="harga-text" style="font-size: 1rem;"><?= formatRupiah($row['harga']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Tgl Pembelian</td>
                                                    <td><?= formatTanggal($row['tanggal_pembelian']) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Metode Bayar</td>
                                                    <td>
                                                        <span class="badge-merk <?= $row['metode_pembayaran'] === 'Cash' ? 'badge-cash' : 'badge-kredit' ?>">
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
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&merk=<?= urlencode($filterMerk) ?>&tipe=<?= urlencode($filterTipe) ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&merk=<?= urlencode($filterMerk) ?>&tipe=<?= urlencode($filterTipe) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&merk=<?= urlencode($filterMerk) ?>&tipe=<?= urlencode($filterTipe) ?>">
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

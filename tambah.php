<?php
$pageTitle = 'Tambah Data ATK';
$pageIcon = 'fas fa-plus-circle';

require_once 'config/database.php';
require_once 'config/functions.php';

$kodeOtomatis = generateKode($conn);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_pengadaan'] ?? '');
    $nama = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $satuan = trim($_POST['satuan'] ?? '');
    $jumlah = (int)trim($_POST['jumlah'] ?? '0');
    $harga = trim($_POST['harga'] ?? '');
    $tanggal = trim($_POST['tanggal_pengadaan'] ?? '');
    $metode = trim($_POST['metode_pembayaran'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (empty($kode)) $errors[] = 'Kode pengadaan harus diisi';
    if (empty($nama)) $errors[] = 'Nama barang harus diisi';
    if (empty($kategori)) $errors[] = 'Kategori harus dipilih';
    if (empty($satuan)) $errors[] = 'Satuan harus dipilih';
    if ($jumlah <= 0) $errors[] = 'Jumlah harus lebih dari 0';
    if (empty($harga) || $harga <= 0) $errors[] = 'Harga harus diisi dan lebih dari 0';
    if (empty($tanggal)) $errors[] = 'Tanggal pengadaan harus diisi';
    if (empty($metode)) $errors[] = 'Metode pembayaran harus dipilih';

    $cekKode = $conn->prepare("SELECT COUNT(*) FROM pengadaan_atk WHERE kode_pengadaan = ?");
    $cekKode->execute([$kode]);
    if ($cekKode->fetchColumn() > 0) {
        $errors[] = 'Kode pengadaan sudah digunakan';
    }

    $gambar = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024;

        if (!in_array($_FILES['gambar']['type'], $allowedTypes)) {
            $errors[] = 'Format gambar harus JPG, PNG, GIF, atau WebP';
        }

        if ($_FILES['gambar']['size'] > $maxSize) {
            $errors[] = 'Ukuran gambar maksimal 5MB';
        }

        if (empty($errors)) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = 'atk_' . time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar);
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO pengadaan_atk (kode_pengadaan, nama_barang, kategori, satuan, jumlah, harga, tanggal_pengadaan, metode_pembayaran, keterangan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode, $nama, $kategori, $satuan, $jumlah, $harga, $tanggal, $metode, $keterangan, $gambar]);

        setFlash('success', 'Data pengadaan ATK berhasil ditambahkan!');
        header('Location: data.php');
        exit;
    }
}

require_once 'includes/header.php';
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-custom alert-danger mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="form-card">
    <div class="form-card-header">
        <h5><i class="fas fa-plus-circle"></i> Form Tambah Data Pengadaan ATK</h5>
    </div>
    <div class="form-card-body">
        <form method="POST" enctype="multipart/form-data" id="form-tambah">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label" for="kode_pengadaan">
                        <i class="fas fa-barcode me-1"></i> Kode Pengadaan <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" class="form-control" id="kode_pengadaan" name="kode_pengadaan"
                        value="<?= htmlspecialchars($_POST['kode_pengadaan'] ?? $kodeOtomatis) ?>" required>
                    <small style="color: #64748b;">Kode otomatis, bisa diubah</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="nama_barang">
                        <i class="fas fa-box me-1"></i> Nama Barang <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                        value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>" placeholder="Contoh: Pensil 2B" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="kategori">
                        <i class="fas fa-tags me-1"></i> Kategori <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategoriOptions = ['Tulis', 'Cetak', 'Kantor', 'Lainnya'];
                        foreach ($kategoriOptions as $k):
                        ?>
                            <option value="<?= $k ?>" <?= ($_POST['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="satuan">
                        <i class="fas fa-ruler me-1"></i> Satuan <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="satuan" name="satuan" required>
                        <option value="">-- Pilih Satuan --</option>
                        <?php
                        $satuanOptions = ['Pack', 'Dus', 'Lusin', 'Pcs', 'Box'];
                        foreach ($satuanOptions as $s):
                        ?>
                            <option value="<?= $s ?>" <?= ($_POST['satuan'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="jumlah">
                        <i class="fas fa-sort-numeric-up me-1"></i> Jumlah <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1"
                        value="<?= htmlspecialchars($_POST['jumlah'] ?? '1') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="harga">
                        <i class="fas fa-money-bill-wave me-1"></i> Harga (Rp) <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" step="1000"
                        value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>" placeholder="Contoh: 250000" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="tanggal_pengadaan">
                        <i class="fas fa-calendar-check me-1"></i> Tanggal Pengadaan <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="date" class="form-control" id="tanggal_pengadaan" name="tanggal_pengadaan"
                        value="<?= htmlspecialchars($_POST['tanggal_pengadaan'] ?? date('Y-m-d')) ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="metode_pembayaran">
                        <i class="fas fa-credit-card me-1"></i> Metode Pembayaran <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Tunai" <?= ($_POST['metode_pembayaran'] ?? '') === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                        <option value="Transfer" <?= ($_POST['metode_pembayaran'] ?? '') === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label" for="keterangan">
                        <i class="fas fa-comment me-1"></i> Keterangan
                    </label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="1"
                        placeholder="Keterangan tambahan (opsional)"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">
                        <i class="fas fa-camera me-1"></i> Upload Gambar Barang
                    </label>
                    <div class="d-flex align-items-start gap-4 flex-wrap">
                        <div class="image-preview-container" id="imagePreview" onclick="document.getElementById('gambar').click()">
                            <div class="placeholder-text">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div style="font-size: 0.8rem;">Klik untuk upload</div>
                                <div style="font-size: 0.7rem;">JPG, PNG, GIF, WebP (max 5MB)</div>
                            </div>
                        </div>
                        <input type="file" class="d-none" id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                    </div>
                </div>

                <div class="col-12">
                    <hr style="border-color: rgba(99,102,241,0.1);">
                    <div class="d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn btn-success-custom" id="btn-simpan">
                            <i class="fas fa-save me-2"></i>Simpan Data
                        </button>
                        <a href="data.php" class="btn btn-danger-custom" style="padding: 10px 24px;">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = '
<script>
    function previewImage(input) {
        const preview = document.getElementById("imagePreview");
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = \'<img src="\' + e.target.result + \'" alt="Preview">\';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>';
require_once 'includes/footer.php';
?>
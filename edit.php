<?php
$pageTitle = 'Edit Data Motor';
$pageIcon = 'fas fa-edit';

require_once 'config/database.php';
require_once 'config/functions.php';

// Ambil data berdasarkan ID
$id = $_GET['id'] ?? null;
if (!$id) {
    setFlash('danger', 'ID data tidak ditemukan!');
    header('Location: data.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM pembelian_motor WHERE id = ?");
$stmt->execute([$id]);
$motor = $stmt->fetch();

if (!$motor) {
    setFlash('danger', 'Data tidak ditemukan!');
    header('Location: data.php');
    exit;
}

$errors = [];

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_pembelian'] ?? '');
    $nama = trim($_POST['nama_motor'] ?? '');
    $merk = trim($_POST['merk'] ?? '');
    $tipe = trim($_POST['tipe'] ?? '');
    $warna = trim($_POST['warna'] ?? '');
    $tahun = trim($_POST['tahun_pembuatan'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $tanggal = trim($_POST['tanggal_pembelian'] ?? '');
    $metode = trim($_POST['metode_pembayaran'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    
    // Validasi
    if (empty($kode)) $errors[] = 'Kode pembelian harus diisi';
    if (empty($nama)) $errors[] = 'Nama motor harus diisi';
    if (empty($merk)) $errors[] = 'Merk harus dipilih';
    if (empty($tipe)) $errors[] = 'Tipe harus dipilih';
    if (empty($warna)) $errors[] = 'Warna harus diisi';
    if (empty($tahun)) $errors[] = 'Tahun pembuatan harus diisi';
    if (empty($harga) || $harga <= 0) $errors[] = 'Harga harus diisi dan lebih dari 0';
    if (empty($tanggal)) $errors[] = 'Tanggal pembelian harus diisi';
    if (empty($metode)) $errors[] = 'Metode pembayaran harus dipilih';
    
    // Cek kode unik (kecuali milik sendiri)
    $cekKode = $conn->prepare("SELECT COUNT(*) FROM pembelian_motor WHERE kode_pembelian = ? AND id != ?");
    $cekKode->execute([$kode, $id]);
    if ($cekKode->fetchColumn() > 0) {
        $errors[] = 'Kode pembelian sudah digunakan oleh data lain';
    }
    
    // Upload gambar baru (jika ada)
    $gambar = $motor['gambar'];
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
            
            // Hapus gambar lama
            if ($motor['gambar'] && file_exists('uploads/' . $motor['gambar'])) {
                unlink('uploads/' . $motor['gambar']);
            }
            
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = 'motor_' . time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar);
        }
    }
    
    // Update database
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE pembelian_motor SET kode_pembelian=?, nama_motor=?, merk=?, tipe=?, warna=?, tahun_pembuatan=?, harga=?, tanggal_pembelian=?, metode_pembayaran=?, keterangan=?, gambar=? WHERE id=?");
        $stmt->execute([$kode, $nama, $merk, $tipe, $warna, $tahun, $harga, $tanggal, $metode, $keterangan, $gambar, $id]);
        
        setFlash('success', 'Data pembelian motor berhasil diperbarui!');
        header('Location: data.php');
        exit;
    }
    
    // Jika ada error, update motor array agar form terisi
    $motor['kode_pembelian'] = $kode;
    $motor['nama_motor'] = $nama;
    $motor['merk'] = $merk;
    $motor['tipe'] = $tipe;
    $motor['warna'] = $warna;
    $motor['tahun_pembuatan'] = $tahun;
    $motor['harga'] = $harga;
    $motor['tanggal_pembelian'] = $tanggal;
    $motor['metode_pembayaran'] = $metode;
    $motor['keterangan'] = $keterangan;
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
        <h5><i class="fas fa-edit"></i> Form Edit Data Pembelian Motor</h5>
    </div>
    <div class="form-card-body">
        <form method="POST" enctype="multipart/form-data" id="form-edit">
            <div class="row g-4">
                <!-- Kode Pembelian -->
                <div class="col-md-6">
                    <label class="form-label" for="kode_pembelian">
                        <i class="fas fa-barcode me-1"></i> Kode Pembelian <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" class="form-control" id="kode_pembelian" name="kode_pembelian" 
                           value="<?= htmlspecialchars($motor['kode_pembelian']) ?>" required>
                </div>
                
                <!-- Nama Motor -->
                <div class="col-md-6">
                    <label class="form-label" for="nama_motor">
                        <i class="fas fa-motorcycle me-1"></i> Nama Motor <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_motor" name="nama_motor" 
                           value="<?= htmlspecialchars($motor['nama_motor']) ?>" required>
                </div>
                
                <!-- Merk -->
                <div class="col-md-4">
                    <label class="form-label" for="merk">
                        <i class="fas fa-tag me-1"></i> Merk <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="merk" name="merk" required>
                        <option value="">-- Pilih Merk --</option>
                        <?php
                        $merkOptions = ['Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'TVS', 'KTM', 'Vespa', 'BMW', 'Ducati', 'Lainnya'];
                        foreach ($merkOptions as $m):
                        ?>
                            <option value="<?= $m ?>" <?= $motor['merk'] === $m ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Tipe -->
                <div class="col-md-4">
                    <label class="form-label" for="tipe">
                        <i class="fas fa-layer-group me-1"></i> Tipe <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="tipe" name="tipe" required>
                        <option value="">-- Pilih Tipe --</option>
                        <?php
                        $tipeOptions = ['Matic', 'Sport', 'Bebek', 'Trail', 'Cruiser', 'Touring', 'Adventure'];
                        foreach ($tipeOptions as $t):
                        ?>
                            <option value="<?= $t ?>" <?= $motor['tipe'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Warna -->
                <div class="col-md-4">
                    <label class="form-label" for="warna">
                        <i class="fas fa-palette me-1"></i> Warna <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="text" class="form-control" id="warna" name="warna" 
                           value="<?= htmlspecialchars($motor['warna']) ?>" required>
                </div>
                
                <!-- Tahun Pembuatan -->
                <div class="col-md-4">
                    <label class="form-label" for="tahun_pembuatan">
                        <i class="fas fa-calendar-alt me-1"></i> Tahun Pembuatan <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="tahun_pembuatan" name="tahun_pembuatan" required>
                        <option value="">-- Pilih Tahun --</option>
                        <?php for ($y = date('Y'); $y >= 2000; $y--): ?>
                            <option value="<?= $y ?>" <?= $motor['tahun_pembuatan'] == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <!-- Harga -->
                <div class="col-md-4">
                    <label class="form-label" for="harga">
                        <i class="fas fa-money-bill-wave me-1"></i> Harga (Rp) <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" step="1000"
                           value="<?= htmlspecialchars($motor['harga']) ?>" required>
                </div>
                
                <!-- Tanggal Pembelian -->
                <div class="col-md-4">
                    <label class="form-label" for="tanggal_pembelian">
                        <i class="fas fa-calendar-check me-1"></i> Tanggal Pembelian <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="date" class="form-control" id="tanggal_pembelian" name="tanggal_pembelian" 
                           value="<?= htmlspecialchars($motor['tanggal_pembelian']) ?>" required>
                </div>
                
                <!-- Metode Pembayaran -->
                <div class="col-md-6">
                    <label class="form-label" for="metode_pembayaran">
                        <i class="fas fa-credit-card me-1"></i> Metode Pembayaran <span style="color: var(--danger);">*</span>
                    </label>
                    <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Cash" <?= $motor['metode_pembayaran'] === 'Cash' ? 'selected' : '' ?>>Cash / Tunai</option>
                        <option value="Kredit" <?= $motor['metode_pembayaran'] === 'Kredit' ? 'selected' : '' ?>>Kredit / Cicilan</option>
                        <option value="Transfer" <?= $motor['metode_pembayaran'] === 'Transfer' ? 'selected' : '' ?>>Transfer Bank</option>
                    </select>
                </div>
                
                <!-- Keterangan -->
                <div class="col-md-6">
                    <label class="form-label" for="keterangan">
                        <i class="fas fa-comment me-1"></i> Keterangan
                    </label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="1"><?= htmlspecialchars($motor['keterangan']) ?></textarea>
                </div>
                
                <!-- Upload Gambar -->
                <div class="col-md-12">
                    <label class="form-label">
                        <i class="fas fa-camera me-1"></i> Upload Gambar Motor
                    </label>
                    <div class="d-flex align-items-start gap-4 flex-wrap">
                        <div class="image-preview-container" id="imagePreview" onclick="document.getElementById('gambar').click()">
                            <?php if ($motor['gambar'] && file_exists('uploads/' . $motor['gambar'])): ?>
                                <img src="uploads/<?= htmlspecialchars($motor['gambar']) ?>" alt="Current">
                            <?php else: ?>
                                <div class="placeholder-text">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div style="font-size: 0.8rem;">Klik untuk upload</div>
                                    <div style="font-size: 0.7rem;">JPG, PNG, GIF, WebP (max 5MB)</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <input type="file" class="d-none" id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                        <div>
                            <small style="color: #64748b;">Kosongkan jika tidak ingin mengubah gambar</small>
                        </div>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="col-12">
                    <hr style="border-color: rgba(99,102,241,0.1);">
                    <div class="d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn btn-success-custom" id="btn-update">
                            <i class="fas fa-save me-2"></i>Update Data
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

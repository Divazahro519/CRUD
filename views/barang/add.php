<?php
require_once '../../config/database.php';
require_once '../../views/header.php';
$db = new Database();

if (!$db->isAdmin()) {
    header("Location: list.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $harga = $_POST['harga'] ?? 0;
    $stok = $_POST['stok'] ?? 0;
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    // Bersihkan format harga jika ada titik
    if (!empty($harga)) {
        $harga = str_replace('.', '', $harga);
        $harga = (int)$harga;
    }
    
    // Variabel untuk gambar
    $gambar = '';
    $gambar_uploaded = false;
    
    // Handle upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $file = $_FILES['gambar'];
        
        // Validasi file - gunakan strtolower untuk ekstensi
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowed_mime_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        // Dapatkan ekstensi file
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $file_mime = mime_content_type($file['tmp_name']);
        
        // Debug info
        error_log("File uploaded: " . $file['name']);
        error_log("File extension: " . $file_ext);
        error_log("File MIME type: " . $file_mime);
        error_log("File temp path: " . $file['tmp_name']);
        
        // Validasi ukuran file
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if ($file['size'] <= $max_size) {
            // Validasi ekstensi dan MIME type
            if (in_array($file_ext, $allowed_extensions) && in_array($file_mime, $allowed_mime_types)) {
                // Generate nama file unik dengan ekstensi asli
                $filename = 'produk_' . time() . '_' . uniqid() . '.' . $file_ext;
                
                // Direktori penyimpanan RELATIF dari root website
                $upload_dir = '../../uploads/';
                
                // Buat folder jika belum ada
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $upload_path = $upload_dir . $filename;
                
                // Debug upload path
                error_log("Upload path: " . $upload_path);
                
                // Pindahkan file
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Simpan path RELATIF untuk database
                    $gambar = 'uploads/' . $filename;
                    $gambar_uploaded = true;
                    
                    // Debug success
                    error_log("File uploaded successfully to: " . $gambar);
                    error_log("File exists at: " . file_exists($upload_path));
                } else {
                    $error = "Gagal mengunggah gambar. Error: " . $file['error'];
                    error_log("Upload failed. Error code: " . $file['error']);
                }
            } else {
                $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF. (Ekstensi: $file_ext, MIME: $file_mime)";
            }
        } else {
            $error = "Ukuran gambar terlalu besar. Maksimal 2MB. (Ukuran: " . round($file['size'] / 1024 / 1024, 2) . " MB)";
        }
    } elseif (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== 4) {
        // Error selain "no file"
        $upload_errors = [
            1 => 'Ukuran file melebihi upload_max_filesize',
            2 => 'Ukuran file melebihi MAX_FILE_SIZE',
            3 => 'File hanya terupload sebagian',
            6 => 'Tidak ada folder temporary',
            7 => 'Gagal menulis file ke disk',
            8 => 'Ekstensi PHP menghentikan upload'
        ];
        $error_code = $_FILES['gambar']['error'];
        $error = "Terjadi kesalahan saat mengunggah gambar: " . ($upload_errors[$error_code] ?? "Error code $error_code");
    }
    
    if (empty($error)) {
        if (empty($nama) || empty($kategori)) {
            $error = "Nama dan kategori harus diisi!";
        } elseif ($harga < 0) {
            $error = "Harga tidak boleh negatif!";
        } elseif ($stok < 0) {
            $error = "Stok tidak boleh negatif!";
        } else {
            // Debug sebelum insert
            error_log("Inserting to database:");
            error_log("Nama: $nama");
            error_log("Kategori: $kategori");
            error_log("Harga: $harga");
            error_log("Stok: $stok");
            error_log("Gambar: $gambar");
            
            // Ganti 'barang' dengan nama tabel yang benar
            $stmt = $db->conn->prepare("INSERT INTO barang (nama, kategori, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
            
            // Bind parameter: s=string, i=integer
            $stmt->bind_param("ssiiss", $nama, $kategori, $harga, $stok, $deskripsi, $gambar);
            
            if ($stmt->execute()) {
                $success = "Produk berhasil ditambahkan!";
                header("refresh:1; url=list.php");
            } else {
                $error = "Gagal menambahkan produk: " . $stmt->error;
                
                // Hapus gambar jika upload berhasil tapi database error
                if ($gambar_uploaded && file_exists('../../' . $gambar)) {
                    unlink('../../' . $gambar);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <style>
        .preview-img {
            max-width: 150px;
            max-height: 150px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            background-color: #f8f9fa;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .required::after {
            content: " *";
            color: red;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .upload-status {
            font-size: 0.875rem;
            margin-top: 5px;
        }
        .upload-success {
            color: #198754;
        }
        .upload-error {
            color: #dc3545;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">
                    <i class="fas fa-plus-circle text-primary"></i> Tambah Produk
                </h3>
                <a href="list.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
            <!-- Debug Info (Hanya tampil jika ada error) -->
            <?php if ($error && strpos($error, 'uploads/') !== false): ?>
            <div class="alert alert-info">
                <h6><i class="fas fa-bug"></i> Debug Info:</h6>
                <small>
                    Path gambar: <code><?php echo $gambar ?? 'Tidak ada'; ?></code><br>
                    File exists: <code><?php echo isset($gambar) && file_exists('../../' . $gambar) ? 'Ya' : 'Tidak'; ?></code><br>
                    Upload dir: <code><?php echo realpath('../../uploads/'); ?></code>
                </small>
            </div>
            <?php endif; ?>
            
            <!-- Alert Messages -->
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                    <div class="mt-2 small">
                        <?php if ($gambar_uploaded): ?>
                        <span class="upload-success">
                            <i class="fas fa-check"></i> Gambar berhasil diupload: 
                            <code><?php echo basename($gambar); ?></code>
                        </span>
                        <?php endif; ?>
                    </div>
                    <p class="mb-0 mt-2 small">
                        <i class="fas fa-sync fa-spin me-1"></i>
                        Mengalihkan ke halaman daftar produk...
                    </p>
                </div>
            <?php endif; ?>
            
            <!-- Form -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data" id="productForm">
                        <!-- Nama Produk -->
                        <div class="mb-3">
                            <label for="nama" class="form-label required">Nama Produk</label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" 
                                   required placeholder="Masukkan nama produk">
                        </div>
                        
                        <!-- Kategori -->
                        <div class="mb-3">
                            <label for="kategori" class="form-label required">Kategori</label>
                            <input type="text" class="form-control" id="kategori" name="kategori" 
                                   value="<?php echo isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : ''; ?>" 
                                   required placeholder="Contoh: Hydrating, Protection">
                            <div class="form-text">Ketik kategori produk</div>
                        </div>
                        
                        <!-- Harga dan Stok -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <input type="text" class="form-control" id="harga" name="harga" 
                                           value="<?php echo isset($_POST['harga']) ? htmlspecialchars($_POST['harga']) : ''; ?>" 
                                           placeholder="0" 
                                           data-raw-value="<?php echo isset($_POST['harga']) ? str_replace('.', '', $_POST['harga']) : ''; ?>">
                                    <div class="form-text small">Contoh: 100.000</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stok" name="stok" 
                                           value="<?php echo isset($_POST['stok']) ? htmlspecialchars($_POST['stok']) : 0; ?>" 
                                           min="0">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gambar -->
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.gif,.webp,image/*">
                            <div class="form-text small">
                                <i class="fas fa-info-circle"></i> 
                                Ukuran maksimal: 2MB. Format: JPG, PNG, GIF, WebP<br>
                                <i class="fas fa-exclamation-triangle"></i> 
                                Pastikan ekstensi file benar (contoh: .jpg, .png)
                            </div>
                            
                            <!-- File Info -->
                            <div id="fileInfo" class="mt-2 small text-muted" style="display: none;">
                                <div>Nama file: <span id="fileName"></span></div>
                                <div>Ukuran: <span id="fileSize"></span></div>
                                <div>Tipe: <span id="fileType"></span></div>
                            </div>
                            
                            <!-- Preview -->
                            <div class="mt-2" id="previewContainer" style="display: none;">
                                <p class="mb-1 small text-muted">Preview:</p>
                                <img id="imagePreview" src="#" alt="Preview Gambar" class="preview-img">
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                                    <i class="fas fa-times"></i> Hapus Gambar
                                </button>
                            </div>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                                      placeholder="Deskripsikan produk Anda..."><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="list.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Information Card -->
            <div class="card mt-3">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        <small class="text-muted">
                            Data akan disimpan ke tabel <strong>barang</strong>. Gambar akan disimpan di folder <strong>uploads/</strong>.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript External dengan tambahan validasi file -->
<script src="../../assets/js/add.js"></script>

<!-- Additional JavaScript for file validation -->
<script>
// Fungsi tambahan untuk menampilkan info file
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileType = document.getElementById('fileType');
    
    if (file) {
        // Tampilkan info file
        fileName.textContent = file.name;
        fileSize.textContent = formatBytes(file.size);
        fileType.textContent = file.type;
        fileInfo.style.display = 'block';
        
        // Validasi ekstensi file
        const allowedExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp'];
        const fileExtension = '.' + file.name.toLowerCase().split('.').pop();
        
        if (!allowedExtensions.includes(fileExtension)) {
            alert('Ekstensi file tidak didukung! Gunakan: ' + allowedExtensions.join(', '));
            this.value = '';
            fileInfo.style.display = 'none';
            return;
        }
    } else {
        fileInfo.style.display = 'none';
    }
});

// Fungsi format bytes
function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}
</script>

<?php require_once '../../views/footer.php'; ?>
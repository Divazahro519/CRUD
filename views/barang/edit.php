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

// Get product data
$id = $_GET['id'] ?? 0;
$stmt = $db->conn->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: list.php");
    exit();
}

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
    
    // Handle upload gambar
    $gambar = $product['gambar'] ?? '';
    $gambar_uploaded = false;
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $file = $_FILES['gambar'];
        
        // Validasi file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (in_array($file['type'], $allowed_types)) {
            if ($file['size'] <= $max_size) {
                // Generate nama file unik
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'produk_' . time() . '_' . uniqid() . '.' . $ext;
                
                // Direktori penyimpanan
                $upload_dir = '../../uploads/';
                
                // Buat folder jika belum ada
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $upload_path = $upload_dir . $filename;
                
                // Pindahkan file
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Hapus gambar lama jika ada
                    if (!empty($gambar) && file_exists('../../' . $gambar)) {
                        unlink('../../' . $gambar);
                    }
                    
                    $gambar = 'uploads/' . $filename;
                    $gambar_uploaded = true;
                } else {
                    $error = "Gagal mengunggah gambar.";
                }
            } else {
                $error = "Ukuran gambar terlalu besar. Maksimal 2MB.";
            }
        } else {
            $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau GIF.";
        }
    }
    
    if (empty($error)) {
        if (empty($nama) || empty($kategori)) {
            $error = "Nama dan kategori harus diisi!";
        } elseif ($harga < 0) {
            $error = "Harga tidak boleh negatif!";
        } elseif ($stok < 0) {
            $error = "Stok tidak boleh negatif!";
        } else {
            $stmt = $db->conn->prepare("UPDATE barang SET nama=?, kategori=?, harga=?, stok=?, deskripsi=?, gambar=? WHERE id=?");
            $stmt->bind_param("ssiissi", $nama, $kategori, $harga, $stok, $deskripsi, $gambar, $id);
            
            if ($stmt->execute()) {
                $success = "Produk berhasil diperbarui!";
                header("refresh:1; url=list.php");
            } else {
                $error = "Gagal memperbarui produk: " . $stmt->error;
                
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
    <title>Edit Produk</title>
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
        .current-image {
            border: 2px solid #0d6efd;
            padding: 3px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">
                        <i class="fas fa-edit text-warning"></i> Edit Produk
                    </h3>
                    <small class="text-muted">ID: <?php echo $product['id']; ?></small>
                </div>
                <a href="list.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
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
                                   value="<?php echo htmlspecialchars($product['nama'] ?? ''); ?>" 
                                   required placeholder="Masukkan nama produk">
                        </div>
                        
                        <!-- Kategori -->
                        <div class="mb-3">
                            <label for="kategori" class="form-label required">Kategori</label>
                            <input type="text" class="form-control" id="kategori" name="kategori" 
                                   value="<?php echo htmlspecialchars($product['kategori'] ?? ''); ?>" 
                                   required placeholder="Contoh: Hydratyng, Protection">
                            <div class="form-text">Ketik kategori produk</div>
                        </div>
                        
                        <!-- Harga dan Stok -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <input type="text" class="form-control" id="harga" name="harga" 
                                           value="<?php echo isset($product['harga']) ? number_format($product['harga'], 0, ',', '.') : ''; ?>" 
                                           placeholder="0" 
                                           data-raw-value="<?php echo $product['harga'] ?? ''; ?>">
                                    <div class="form-text small">Contoh: 100.000</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stok" name="stok" 
                                           value="<?php echo $product['stok'] ?? 0; ?>" 
                                           min="0">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gambar -->
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            
                            <!-- Gambar Saat Ini -->
                            <?php if (!empty($product['gambar']) && file_exists('../../' . $product['gambar'])): ?>
                            <div class="mb-3">
                                <p class="mb-1 small text-muted">Gambar saat ini:</p>
                                <img src="../../<?php echo htmlspecialchars($product['gambar']); ?>" 
                                     alt="Gambar Produk" 
                                     class="preview-img current-image"
                                     style="max-width: 200px; max-height: 200px;">
                                <div class="form-text small">
                                    <i class="fas fa-info-circle text-info"></i>
                                    Kosongkan jika tidak ingin mengubah gambar
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <div class="form-text small">
                                Ukuran maksimal: 2MB. Format: JPG, PNG, GIF, WebP
                            </div>
                            
                            <!-- Preview Gambar Baru -->
                            <div class="mt-2" id="previewContainer" style="display: none;">
                                <p class="mb-1 small text-muted">Preview gambar baru:</p>
                                <img id="imagePreview" src="#" alt="Preview Gambar" class="preview-img">
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                                    <i class="fas fa-times"></i> Hapus
                                </button>
                            </div>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                                      placeholder="Deskripsikan produk Anda..."><?php echo htmlspecialchars($product['deskripsi'] ?? ''); ?></textarea>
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
                                <button type="submit" class="btn btn-warning" id="submitBtn">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Information Card -->
            <div class="card mt-3">
                <div class="card-body py-2">
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                <small class="text-muted">
                                    ID: <?php echo $product['id']; ?>
                                </small>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">
                                <i class="fas fa-history me-1"></i>
                                Diperbarui: <?php echo date('d/m/Y H:i:s'); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include JavaScript External (gunakan yang sama dengan add.js) -->
<script src="../../assets/js/add.js"></script>

<?php require_once '../../views/footer.php'; ?>
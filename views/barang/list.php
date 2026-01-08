<?php
require_once '../../config/database.php';
require_once '../../views/header.php';
$db = new Database();

// Search filter - HARUS didefinisikan SEBELUM digunakan
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
if ($search) {
    $where = "WHERE nama LIKE '%$search%' OR kategori LIKE '%$search%'";
}

// Pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records
$totalResult = $db->conn->query("SELECT COUNT(*) as total FROM barang $where");
$totalRows = $totalResult ? $totalResult->fetch_assoc()['total'] : 0;
$totalPages = ceil($totalRows / $limit);

// Query produk (TANPA kolom 'merk')
$query = "SELECT * FROM barang $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $db->conn->query($query);
?>

<!-- Tampilkan message jika ada -->
<?php if (isset($_SESSION['success_message'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
    <i class="fas fa-check-circle me-2"></i>
    <?php echo $_SESSION['success_message']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['success_message']); endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorMessage">
    <i class="fas fa-exclamation-circle me-2"></i>
    <?php echo $_SESSION['error_message']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php unset($_SESSION['error_message']); endif; ?>

<!-- Header dengan tombol kembali -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">
            <i class="fas fa-list"></i> Data Skincare
        </h2>
        <small class="text-muted">Total: <?php echo $totalRows; ?> produk ditemukan</small>
    </div>
    <div>
        <a href="../../index.php" class="btn btn-outline-primary me-2">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <?php if ($db->isAdmin()): ?>
        <?php endif; ?>
    </div>
</div>

<!-- Search Form -->
<form method="GET" action="" class="row g-3 mb-4">
    <div class="col-md-8">
        <input type="text" class="form-control" name="search" placeholder="Cari produk (nama, kategori)..." value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-search"></i> Cari
        </button>
    </div>
    <div class="col-md-2">
        <a href="list.php" class="btn btn-secondary w-100">
            <i class="fas fa-redo"></i> Reset
        </a>
    </div>
</form>

<!-- Products Table -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="produkTable">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th width="80">Gambar</th>
                        <th>Nama Produk</th>
                        <th width="120">Kategori</th>
                        <th width="120">Harga</th>
                        <th width="100">Stok</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && $result->num_rows > 0):
                        $no = $offset + 1;
                        while ($row = $result->fetch_assoc()):
                            // Tentukan path gambar default jika tidak ada gambar
                            $gambar = !empty($row['gambar']) ? '../../assets/img/' . $row['gambar'] : '../../assets/img/default-product.jpg';
                            // Warna badge berdasarkan stok
                            $badge_class = ($row['stok'] ?? 0) > 20 ? 'bg-success' : 
                                          (($row['stok'] ?? 0) > 5 ? 'bg-warning' : 'bg-danger');
                    ?>
                        <tr>
                            <td class="align-middle text-center"><?php echo $no++; ?></td>
                            <td class="align-middle">
                                <div class="product-image-wrapper">
                                    <img src="<?php echo $gambar; ?>" 
                                         alt="<?php echo htmlspecialchars($row['nama']); ?>" 
                                         class="product-image rounded"
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='../../assets/img/default-product.jpg';"
                                         data-bs-toggle="tooltip" 
                                         data-bs-placement="top" 
                                         title="<?php echo htmlspecialchars($row['nama']); ?>">
                                </div>
                            </td>
                            <td class="align-middle">
                                <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                <?php if (!empty($row['deskripsi'])): ?>
                                <small class="d-block text-muted mt-1">
                                    <?php echo mb_strimwidth(htmlspecialchars($row['deskripsi']), 0, 50, '...'); ?>
                                </small>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($row['kategori'] ?? 'Tidak ada'); ?>
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="fw-bold text-primary">
                                    Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $row['stok'] ?? 0; ?> pcs
                                </span>
                            </td>
                            <td class="align-middle text-center">
                                <div class="d-flex justify-content-center">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-warning me-1 btn-edit" 
                                       title="Edit Produk"
                                       data-bs-toggle="tooltip"
                                       data-id="<?php echo $row['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($db->isAdmin()): ?>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger btn-delete" 
                                       title="Hapus Produk"
                                       data-bs-toggle="tooltip"
                                       data-id="<?php echo $row['id']; ?>"
                                       data-nama="<?php echo htmlspecialchars($row['nama']); ?>"
                                       onclick="return confirmDelete(this);">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3"></i>
                                    <h5><?php echo $search ? 'Produk tidak ditemukan' : 'Belum ada data produk'; ?></h5>
                                    <p class="mb-0">
                                        <?php echo $search ? 'Tidak ditemukan produk dengan kata kunci "' . htmlspecialchars($search) . '"' : 'Silakan tambahkan produk terlebih dahulu.'; ?>
                                    </p>
                                    <?php if ($db->isAdmin() && !$search): ?>
                                    <a href="add" class="btn btn-success mt-3">
                                        <i class="fas fa-plus"></i> Tambah Produk Pertama
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Menampilkan halaman <?php echo $page; ?> dari <?php echo $totalPages; ?>
                <span class="ms-2">•</span>
                <span class="ms-2">Total: <?php echo $totalRows; ?> produk</span>
            </div>
            
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php 
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1&search=<?php echo urlencode($search); ?>">1</a>
                    </li>
                    <?php if ($startPage > 2): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                    
                    <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?>
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $totalPages; ?>&search=<?php echo urlencode($search); ?>">
                            <?php echo $totalPages; ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Tombol tambahan di bawah -->
<div class="mt-4 text-center">
    <a href="list.php" class="btn btn-outline-secondary ms-2">
        <i class="fas fa-redo me-1"></i> Refresh Halaman
    </a>
</div>

<!-- JavaScript untuk konfirmasi delete dan auto-hide message -->
<script>
// Fungsi konfirmasi delete
function confirmDelete(link) {
    const nama = link.getAttribute('data-nama');
    const id = link.getAttribute('data-id');
    return confirm(`Apakah Anda yakin ingin menghapus produk "${nama}" (ID: ${id})?`);
}

// Auto-hide alert messages setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
    
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 500);
        }, 5000);
    }
    
    if (errorMessage) {
        setTimeout(() => {
            errorMessage.style.opacity = '0';
            setTimeout(() => {
                errorMessage.style.display = 'none';
            }, 500);
        }, 5000);
    }
    
    // Tambahkan transition untuk fade out
    if (successMessage || errorMessage) {
        const style = document.createElement('style');
        style.textContent = `
            .alert {
                transition: opacity 0.5s ease;
            }
        `;
        document.head.appendChild(style);
    }
});
</script>

<?php require_once '../../views/footer.php'; ?>
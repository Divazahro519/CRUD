<?php require_once 'header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card welcome-card">
            <div class="card-body text-center">
                <h1>Welcome to Skincare Management System</h1>
                <p class="lead">Manage your skincare products efficiently</p>
                <div class="mt-4">
                    <a href="../barang/list.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-list"></i> View Products
                    </a>
                    <?php if ($db->isAdmin()): ?>
                    <a href="../barang/add" class="btn btn-success btn-lg">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h5><i class="fas fa-cubes"></i> Total Products</h5>
                <?php
                $result = $db->conn->query("SELECT COUNT(*) as total FROM barang");
                $total = $result->fetch_assoc()['total'];
                ?>
                <h2><?php echo $total; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h5><i class="fas fa-users"></i> User Role</h5>
                <h2><?php echo $_SESSION['role']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h5><i class="fas fa-user"></i> Welcome</h5>
                <h2><?php echo $_SESSION['username']; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="container my-5">
    <div class="row g-4">
        <!-- MAIN AREA -->
        <div class="col-md-8">
            <!-- Feature Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Gambar dari folder img dengan ukuran tetap -->
                        <img src="../../assets/img/Skintific.jpg" 
                             alt="Skintific Product" 
                             class="img-fluid card-img-top"
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Skintific 5X Ceramide Gel</h5>
                            <p class="card-text small text-muted">
                                Memperbaiki dan menjaga skin barrier yang rusak.
                            </p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Gambar placeholder dengan warna biru pastel -->
                        <img src="../../assets/img/MSH.jpg" 
                             alt="Product 2" 
                             class="img-fluid card-img-top"
                             style="height: 200px; object-fit: cover; background-color: #a3d9ff;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Skintific MSH Niacinamide</h5>
                            <p class="card-text small text-muted">
                                Mencerahkan kulit secara signifikan dan meredakan kemerahan.
                            </p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Gambar placeholder dengan warna hijau pastel -->
                        <img src="../../assets/img/DarkSpot.jpg" 
                             alt="Product 3" 
                             class="img-fluid card-img-top"
                             style="height: 200px; object-fit: cover; background-color: #71e6d4;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Skintific Symwhite 377 Dark Spot</h5>
                            <p class="card-text small text-muted">
                               Menyamarkan noda hitam (dark spots) dan meratakan warna kulit.
                            </p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles -->
            <article class="mb-4">
                <h3 class="fw-semibold mb-3">Skin1004 Madagascar Centella Tone Brightening</h3>
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <!-- Gambar artikel 1 -->
                        <img src="../../assets/img/SKIN1004.jpg" 
                             alt="Article Image 1" 
                             class="img-fluid rounded"
                             style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <p>
                            Paket Skin1004 Tone Brightening adalah rangkaian
                            skincare pencerah berbahan dasar Centella Asiatica
                            dan teknologi MadeWhite yang efektif menyamarkan noda 
                            hitam serta meratakan warna kulit tanpa memicu iritasi.
                        </p>
                    </div>
                </div>
            </article>

            <article>
                <h3 class="fw-semibold mb-3">Second Highlight Section</h3>
                <div class="row align-items-center flex-md-row-reverse">
                    <div class="col-md-4">
                        <!-- Gambar artikel 2 -->
                        <img src="../assets/img/article2.jpg" 
                             alt="Article Image 2" 
                             class="img-fluid rounded"
                             style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <p>
                            Use Bootstrap cards, buttons, and utilities to create rich,
                            accessible web layouts — without writing custom CSS floats or
                            positioning manually.
                        </p>
                    </div>
                </div>
            </article>
        </div>

        <!-- SIDEBAR -->
        <aside class="col-md-4">
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-primary text-white fw-semibold">
                    Quick Links
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Documentation</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Bootstrap Examples</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Tutorial Videos</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none">Community Forum</a></li>
                </ul>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white fw-semibold">
                    About This Site
                </div>
                <div class="card-body">
                    <p class="card-text">
                        This layout was built entirely with Twitter Bootstrap 5,
                        showcasing responsive design, clean grid usage, and modular
                        components.
                    </p>
                </div>
            </div>
        </aside>
    </div>
</main>

<?php require_once 'footer.php'; ?>
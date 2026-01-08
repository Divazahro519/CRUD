<?php
session_start();
require_once 'config/database.php';
$db = new Database();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #28a745;
            --warning: #ffc107;
            --info: #17a2b8;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand {
            color: var(--primary) !important;
            font-weight: 700;
            font-size: 1.3rem;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #ffffff;
            border-radius: 15px;
            border: none;
        }
        
        .stat-card {
            border-radius: 10px;
            border: none;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        .card {
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }
        
        .card-header {
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }
        
        .list-group-item {
            border: none;
            padding: 12px 20px;
            transition: background-color 0.2s;
        }
        
        .list-group-item:hover {
            background-color: #f8f9fa;
        }
        
        @media (max-width: 768px) {
            .welcome-card .btn-lg {
                font-size: 1rem;
                padding: 10px 20px;
                margin-bottom: 10px;
            }
            
            .display-4 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-spa me-2"></i>Skincare Management
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/barang/list.php">
                            <i class="fas fa-box me-1"></i> Products
                        </a>
                    </li>
                    <?php if ($role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="views/barang/add.php">
                            <i class="fas fa-plus-circle me-1"></i> Add Product
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                           data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?php echo htmlspecialchars($username); ?>
                            <span class="badge bg-primary ms-1">
                                <?php echo htmlspecialchars($role); ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-user me-2"></i> Profile
                            </a></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="nav-link" href="auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card welcome-card">
                    <div class="card-body text-center">
                        <h1>Welcome to Skincare Management System</h1>
                        <p class="lead">Manage your skincare products efficiently</p>
                        <div class="mt-4">
                            <a href="views/barang/list.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-list"></i> View Products
                            </a>
                            <?php if ($db->isAdmin()): ?>
                            <a href="views/barang/add.php" class="btn btn-success btn-lg">
                                <i class="fas fa-plus"></i> Add New Product
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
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
        <main class="my-5">
            <div class="row g-4">
                <!-- MAIN AREA -->
                <div class="col-md-8">
                    <!-- Feature Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <!-- Gambar dari folder img dengan ukuran tetap -->
                                <img src="assets/img/Skintific.jpg" 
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
                                <img src="assets/img/MSH.jpg" 
                                     alt="Product 2" 
                                     class="img-fluid card-img-top"
                                     style="height: 200px; object-fit: cover;">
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
                                <img src="assets/img/DarkSpot.jpg" 
                                     alt="Product 3" 
                                     class="img-fluid card-img-top"
                                     style="height: 200px; object-fit: cover;">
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
                                <img src="assets/img/SKIN1004.jpg" 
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
                        <h3 class="fw-semibold mb-3">Skin1004 Madagascar Centella</h3>
                        <div class="row align-items-center flex-md-row-reverse">
                            <div class="col-md-4">
                                <!-- Gambar artikel 2 -->
                                <img src="assets/img/skin.jpeg" 
                                     alt="Article Image 2" 
                                     class="img-fluid rounded"
                                     style="height: 250px; object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <p>
                                    Paket Skin1004 Madagascar Centella adalah 
                                    rangkaian skincare ikonik yang fokus utamanya
                                    adalah Soothing & Hydrating untuk menenangkan 
                                    kulit yang sedang iritasi, kemerahan, atau berjerawat.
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
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
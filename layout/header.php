<?php
$username = $_SESSION['user_name'] ?? 'BKK Cafe'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
    :root {
        --first: #5c1a1b;
        --second: #fdf5e6;
    }
    body { background-color: #f4f4f5; font-family:'poppins', sans-serif; }
    
    .navbar-custom { background-color: var(--first); padding: 10px 0; }
    .navbar-custom .navbar-brand { font-size: 1.25rem; margin-right: 2rem; }
    .navbar-custom .nav-link { color: rgba(255, 255, 255, 0.7); font-size: 0.95rem; }
    .navbar-custom .nav-link:hover { color: white; }
    .navbar-custom .nav-link.active { color: white !important; font-weight: bold; }
    
    .user-dropdown-toggle {
        background: transparent;
        color: white;
        border: 1px solid white;
        padding: 5px 15px;
        border-radius: 5px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .user-dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }
</style>
<nav class="navbar navbar-expand-lg navbar-custom mb-3">
    <div class="container py-1">
        <a class="navbar-brand text-white" href="#">CdTwin POS</a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($active_page) && $active_page == 'kasir') ? 'active' : '' ?>" href="../cashier/index.php">Cashier</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($active_page) && $active_page == 'komoditas') ? 'active' : '' ?>" href="../comodity/index.php">Comodity</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($active_page) && $active_page == 'laporan') ? 'active' : '' ?>" href="../sales/index.php">Sales Report</a>
                </li>
            </ul>
            
            <div class="dropdown">
                <a href="#" class="user-dropdown-toggle dropdown-toggle" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= htmlspecialchars($username) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                    <li><a class="dropdown-item text-danger" href="../auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
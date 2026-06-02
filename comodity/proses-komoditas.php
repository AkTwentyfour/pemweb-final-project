<?php
session_start();
require '../koneksi.php';

// parameter
$aksi = $_GET['aksi'] ?? '';
$timestamp = date('Y-m-d H:i:s');
$upload_dir = '../assets/';

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

try {
    // add data logic
    if ($aksi == 'add') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $category_id = $_POST['comodity_category_id'];
        $cogs = 0;

        $image_name = 'placeholder-red.png';

        // upload image
        if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
            $image_name = time() . '_' . basename($_FILES['images']['name']);
            move_uploaded_file($_FILES['images']['tmp_name'], $upload_dir . $image_name);
        }

        $stmt = $pdo->prepare("
            INSERT INTO comodities (name, price, cogs, stock, comodity_category_id, images, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $price, $cogs, $stock, $category_id, $image_name, $timestamp, $timestamp]);

        $_SESSION['msg'] = "Menu komoditas berhasil ditambahkan!";
    }
    
    // edit data logic
    elseif ($aksi == 'edit') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        $category_id = $_POST['comodity_category_id'];

        if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
            
            $stmt_old = $pdo->prepare("SELECT images FROM comodities WHERE id = ?");
            $stmt_old->execute([$id]);
            $old_img = $stmt_old->fetchColumn();
            
            if ($old_img && file_exists($upload_dir . $old_img)) {
                unlink($upload_dir . $old_img);
            }

            $image_name = time() . '_' . basename($_FILES['images']['name']);
            move_uploaded_file($_FILES['images']['tmp_name'], $upload_dir . $image_name);

            $stmt = $pdo->prepare("
                UPDATE comodities 
                SET name=?, price=?, stock=?, comodity_category_id=?, images=?, updated_at=? 
                WHERE id=?
            ");
            $stmt->execute([$name, $price, $stock, $category_id, $image_name, $timestamp, $id]);

        } else {
            $stmt = $pdo->prepare("
                UPDATE comodities 
                SET name=?, price=?, stock=?, comodity_category_id=?, updated_at=? 
                WHERE id=?
            ");
            $stmt->execute([$name, $price, $stock, $category_id, $timestamp, $id]);
        }

        $_SESSION['msg'] = "Menu komoditas berhasil diupdate!";
    }
    
    // delete data logic
    elseif ($aksi == 'delete') {
        $id = $_POST['id'];

        $stmt_old = $pdo->prepare("SELECT images FROM comodities WHERE id = ?");
        $stmt_old->execute([$id]);
        $old_img = $stmt_old->fetchColumn();
        
        // if ($old_img && file_exists($upload_dir . $old_img)) {
        //     unlink($upload_dir . $old_img);
        // }

        // Hapus data dari tabel
        $stmt = $pdo->prepare("DELETE FROM comodities WHERE id=?");
        $stmt->execute([$id]);

        $_SESSION['msg'] = "Menu komoditas berhasil dihapus!";
    }

} catch (PDOException $e) {
    $_SESSION['msg'] = "Gagal memproses data: " . $e->getMessage();
}

header("Location: index.php");
exit;
?>
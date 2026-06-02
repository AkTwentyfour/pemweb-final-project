<?php
session_start();
require '../koneksi.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $user_id = $_SESSION['user_id'] ?? 1; 

    $total_amount = $_POST['total_amount'];
    $cash_paid = $_POST['cash_paid'];
    $change_amount = $cash_paid - $total_amount;
    
    $timestamp = date('Y-m-d H:i:s');
    
    $comodity_ids = $_POST['comodity_id'];
    $quantities = $_POST['quantity'];
    $prices = $_POST['price'];
    $subtotals = $_POST['subtotal'];

    try {
        
        $pdo->beginTransaction();
        
        $gross_profit = 0;
        
        foreach ($comodity_ids as $index => $c_id) {
            
            $stmt_cogs = $pdo->prepare("SELECT cogs FROM comodities WHERE id = ?");
            $stmt_cogs->execute([$c_id]);
            $cogs = $stmt_cogs->fetchColumn();
            
            $qty = $quantities[$index];
            $price = $prices[$index];
            
            $gross_profit += ($price - $cogs) * $qty;
        }

        $stmt_sale = $pdo->prepare("
            INSERT INTO sales (sale_date, gross_profit, total_amount, cash_paid, change_amount, user_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt_sale->execute([
            $timestamp, 
            $gross_profit, 
            $total_amount, 
            $cash_paid, 
            $change_amount, 
            $user_id, 
            $timestamp, 
            $timestamp
        ]);

        $sale_id = $pdo->lastInsertId();
        
        $stmt_item = $pdo->prepare("
            INSERT INTO sales_items (sale_id, comodity_id, quantity, price, subtotal, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        for ($i = 0; $i < count($comodity_ids); $i++) {
            $stmt_item->execute([
                $sale_id,
                $comodity_ids[$i],
                $quantities[$i],
                $prices[$i],
                $subtotals[$i],
                $timestamp,
                $timestamp
            ]);
        }
        
        $pdo->commit();
        
        $_SESSION['success_msg'] = "Transaksi berhasil disimpan!";
        header("Location: index.php");
        exit;

    } catch (Exception $e) {
        
        $pdo->rollBack();
        die("Gagal menyimpan transaksi: " . $e->getMessage());
    }
    
} else {
    
    header("Location: index.php");
    exit;
}
?>
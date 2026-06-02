<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT sales.*, users.name as cashier_name 
    FROM sales 
    LEFT JOIN users ON sales.user_id = users.id 
    WHERE users.id = ? 
    ORDER BY sales.sale_date DESC
");

$stmt->execute([$user_id]);
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_revenue = 0;
$total_profit = 0;
$total_transactions = count($sales);

foreach ($sales as $sale) {
    $total_revenue += $sale['total_amount'];
    $total_profit += $sale['gross_profit'];
}

$active_page = 'laporan';
require '../layout/header.php';
?>

<div class="container mt-2">
    <div class="row mb-3 gy-2">
        <div class="col-md-4">
            <div class="card text-white h-100" style="background-color: var(--first); border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h6 class="card-title text-white-50 mb-1">Total Pendapatan Kotor</h6>
                    <h3 class="card-text fw-bold mb-0">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="background-color: #198754; color: white; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h6 class="card-title text-white-50 mb-1">Total Keuntungan Bersih (Profit)</h6>
                    <h3 class="card-text fw-bold mb-0">Rp <?= number_format($total_profit, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="background-color: var(--second); border: 1px solid var(--first); box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h6 class="card-title mb-1" style="color: var(--first);">Jumlah Transaksi</h6>
                    <h3 class="card-text fw-bold mb-0" style="color: var(--first);"><?= $total_transactions ?> Trx</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="background-color: var(--second); border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="card-body p-4">
            <h5 class="mb-3 fw-bold" style="color: var(--first);">Riwayat Transaksi Terakhir</h5>
            
            <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0" style="background-color: white;">
                    <thead style="position: sticky; top: 0; z-index: 1;">
                        <tr style="background-color: var(--first); color: white;">
                            <th class="py-3 px-3 rounded-start">No</th>
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">Kasir</th>
                            <th class="py-3 px-3 text-end">Total Belanja</th>
                            <th class="py-3 px-3 text-end">Dibayar</th>
                            <th class="py-3 px-3 text-end">Kembalian</th>
                            <th class="py-3 px-3 text-center rounded-end">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_transactions > 0): ?>
                            <?php $no = 1; foreach ($sales as $sale): ?>
                                <tr>
                                    <td class="px-3"><?= $no++ ?></td>
                                    <td class="px-3"><?= date('d M Y, H:i', strtotime($sale['sale_date'])) ?></td>
                                    <td class="px-3"><?= htmlspecialchars($sale['cashier_name'] ?? 'Tidak diketahui') ?></td>
                                    <td class="px-3 text-end fw-bold">Rp <?= number_format($sale['total_amount'], 0, ',', '.') ?></td>
                                    <td class="px-3 text-end text-success">Rp <?= number_format($sale['cash_paid'], 0, ',', '.') ?></td>
                                    <td class="px-3 text-end">Rp <?= number_format($sale['change_amount'], 0, ',', '.') ?></td>
                                    <td class="px-3 text-center">
                                        <button class="btn btn-sm btn-outline-secondary" onclick="alert('Fitur detail item bisa dikembangkan lebih lanjut!')">
                                            Lihat
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require '../layout/footer.php'; ?>
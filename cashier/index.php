<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$stmt_categories = $pdo->query("SELECT * FROM comodity_categories");
$comodityCategories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);

$stmt_comodities = $pdo->query("SELECT * FROM comodities");
$comodities = $stmt_comodities->fetchAll(PDO::FETCH_ASSOC);

$active_page = 'kasir';
require '../layout/header.php';
?>

<?php if (isset($_SESSION['success_msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        <?= $_SESSION['success_msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success_msg']); ?>
<?php endif; ?>

<div class="container">
    <div class="row gy-3 mt-2">
        <!-- menu card -->
        <div class="col-md-8 mt-0">
            <div class="card" style="background-color: var(--second); border:none;">
                <div class="card-body p-4">
                    <div class="row pb-2" style="z-index: 1000;">
                        <div id="searchForm" class="search col-4" style="overflow: hidden">
                            <input type="text" id="searchInput" class="form-control" name="search-product" placeholder="Cari sesuatu...">
                        </div>
                        <div class="col-8 d-flex align-items-center gap-1 scroll-horizontal" style="scrollbar-width: none;">
                            <button class="filter-btn btn filter-btn-active" data-value="all">all</button>
                            <?php foreach ($comodityCategories as $category): ?>
                                <button class="filter-btn btn" data-value="<?= $category['id'] ?>">
                                    <?= htmlspecialchars($category['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="scroll-card" style="height: 70vh; max-height: 70vh; scrollbar-width: none;">
                        <div class="row g-3 flex-wrap">
                            <?php 
                            $iteration = 0;
                            foreach ($comodities as $item): 
                                $iteration++;
                                $zIndex = ($iteration === 1 || $iteration % 4 === 0) ? 'z-index:100;' : '';
                            ?>
                                <div class="col-sm-4 item-col" data-category="<?= $item['comodity_category_id'] ?>" style="<?= $zIndex ?>">
                                    <div class="item"
                                        style="background-image: url('../assets/<?= htmlspecialchars($item['images']) ?>')"
                                        data-id="<?= $item['id'] ?>" 
                                        name="<?= htmlspecialchars($item['name']) ?>"
                                        data-price="<?= $item['price'] ?>" 
                                        data-count="0" 
                                        data-quantity="0">
                                        
                                        <div class="item-info">
                                            <div>
                                                <div class="fs-6"><?= htmlspecialchars($item['name']) ?></div>
                                                <div class="fs-6">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                            </div>
                                            <div class="count">
                                                <div id="amount">0</div>
                                                <button id="minus" data-target="<?= htmlspecialchars($item['name']) ?>">-</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- receipt card section -->
        <div class="col-md-4 mt-0">
            <div class="card p-1" style="background-color: var(--second); border:none; height: 100%;">
                <div class="card-body p-2 scroll-card">
                    <div class="card border-0 purchase-details" style="height: 100%;">
                        <div class="card-body d-flex flex-column">
                            <div style="max-height: 38vh; overflow: scroll; scrollbar-width: none;">
                                <table class="table table-borderless cashier-table">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th>Value</th>
                                            <th>Prices</th>
                                        </tr>
                                    </thead>
                                    <tbody id="item-detail">
                                        </tbody>
                                </table>
                            </div>
                            <div id="item-total" class="d-flex justify-content-between fw-bold fs-5 mb-2 mt-auto">
                                <div>Total</div>
                                <div id="total">0</div>
                            </div>
                            <div class="d-flex justify-content-between mb-2" style="background: white; border-radius: 5px;">
                                <div class="fw-bold">Kembali</div>
                                <div id="change_amount" class="fw-bold text-success"></div>
                            </div>
                            
                            <div id="total-count">
                                <form action="proses-transaksi.php" method="POST">
                                    <div id="input">
                                        </div>
                                    
                                    <div class="d-flex justify-content-between mb-2">
                                        <label for="cash" class="form-label fw-bold">Uang Diterima</label>
                                        <div class="fw-bold cash-output fw-bold"></div>
                                    </div>

                                    <div class="input-group mb-3">
                                        <span class="input-group-text">Rp.</span>
                                        <input type="text" id="cash_paid_display" class="form-control cash-input" placeholder="0" required>
                                    </div>
                                    
                                    <input type="hidden" name="cash_paid" id="cash_paid">

                                    <div class="d-flex gap-2 mt-3">
                                        <button type="button" class="btn count-btn">Hitung</button>
                                        <button type="submit" class="btn save-btn">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    // search feature
    const searchInput = document.querySelector('input[name="search-product"]');
    searchInput.addEventListener("input", function() {
        const query = this.value.toLowerCase().trim();
        const items = document.querySelectorAll(".item-col");
        items.forEach((item) => {
            const name = item.querySelector(".item").getAttribute("name").toLowerCase();
            if (name.includes(query)) {
                item.classList.remove("hide");
            } else {
                item.classList.add("hide");
            }
        });
    });

    // format rupiah 1 dolar = 2ribu
    const cashInput = document.getElementById('cash_paid_display');
    const formElement = document.querySelector('form');
    
    // chart
    document.addEventListener("DOMContentLoaded", function () {
        const filterBtns = document.querySelectorAll(".filter-btn");
        const colItems = document.querySelectorAll(".item-col");

        filterBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                const category = btn.getAttribute("data-value");
                const active = document.querySelector(".filter-btn-active");
                if (active) {
                    active.classList.remove("filter-btn-active");
                }
                btn.classList.add("filter-btn-active");

                colItems.forEach((item) => {
                    if (category === "all" || item.getAttribute("data-category") === category) {
                        item.classList.remove("hide");
                    } else {
                        item.classList.add("hide");
                    }
                });
            });
        });

        const items = document.querySelectorAll(".item");
        const displayInput = document.getElementById("cash_paid_display");
        const hiddenInput = document.getElementById("cash_paid");
        const changeAmount = document.getElementById("change_amount");
        const cashOutput = document.querySelector(".cash-output");
        let temporaryTotal = 0;

        items.forEach((element) => {
            let click = parseInt(element.getAttribute("data-count"));
            const name = element.getAttribute("name");
            const price = parseInt(element.getAttribute("data-price"));
            let quantity = parseInt(element.getAttribute("data-quantity"));
            const itemId = element.getAttribute("data-id");
            const itemDetail = document.getElementById("item-detail");
            const amountDisplay = element.querySelector("#amount");
            let totalDisplay = document.getElementById("total");
            let totalPrice = 0;
            const input = document.getElementById("input");

            element.addEventListener("click", (event) => {
                if (click == 0) {
                    click++;
                    element.setAttribute("data-count", click);
                    element.style.border = "4px solid lightgreen";

                    const itemRow = document.createElement("tr");
                    itemRow.setAttribute("data-id", itemId);
                    itemDetail.appendChild(itemRow);

                    const itemName = document.createElement("td");
                    itemName.appendChild(document.createTextNode(name));
                    itemRow.appendChild(itemName);

                    const itemQuantity = document.createElement("td");
                    itemQuantity.classList.add("quantity");
                    itemQuantity.setAttribute("data-id", itemId);
                    quantity += 1;
                    element.setAttribute("data-quantity", quantity);
                    itemQuantity.appendChild(document.createTextNode(quantity));
                    itemRow.appendChild(itemQuantity);

                    const itemPrice = document.createElement("td");
                    itemPrice.appendChild(document.createTextNode(price.toLocaleString("id-ID")));
                    itemRow.appendChild(itemPrice);

                    amountDisplay.innerHTML = quantity;

                    temporaryTotal = temporaryTotal + price;
                    totalDisplay.innerHTML = temporaryTotal.toLocaleString("id-ID");
                    displayInput.value = '';
                    hiddenInput.value = '';
                    changeAmount.innerHTML = '';
                    cashOutput.innerHTML = '';

                    // input hidden untuk PHP
                    const inputId = document.createElement("input");
                    inputId.setAttribute("comodity", itemId);
                    inputId.setAttribute("type", "hidden");
                    inputId.setAttribute("name", "comodity_id[]");
                    inputId.setAttribute("value", itemId);

                    const inputQuantity = document.createElement("input");
                    inputQuantity.setAttribute("quantity", itemId);
                    inputQuantity.setAttribute("type", "hidden");
                    inputQuantity.setAttribute("name", "quantity[]");
                    inputQuantity.setAttribute("value", quantity);

                    const inputPrice = document.createElement("input");
                    inputPrice.setAttribute("price", itemId);
                    inputPrice.setAttribute("type", "hidden");
                    inputPrice.setAttribute("name", "price[]");
                    inputPrice.setAttribute("value", price);

                    const inputTotal = document.createElement("input");
                    inputTotal.setAttribute("subtotal", itemId);
                    inputTotal.setAttribute("type", "hidden");
                    inputTotal.setAttribute("name", "subtotal[]");
                    inputTotal.setAttribute("value", temporaryTotal);

                    input.appendChild(inputId);
                    input.appendChild(inputQuantity);
                    input.appendChild(inputPrice);
                    input.appendChild(inputTotal);
                } else {
                    quantity += 1;
                    click += 1;
                    element.setAttribute("data-quantity", quantity);
                    amountDisplay.innerHTML = quantity;

                    document.querySelector(`input[quantity="${itemId}"]`).setAttribute("value", quantity);
                    document.querySelector(`.quantity[data-id="${itemId}"]`).innerHTML = quantity;

                    totalPrice = price + temporaryTotal;
                    temporaryTotal = totalPrice;
                    totalDisplay.innerHTML = totalPrice.toLocaleString("id-ID");
                    
                    let currentSubtotal = document.querySelector(`input[subtotal="${itemId}"]`);
                    if(currentSubtotal) currentSubtotal.setAttribute("value", quantity * price);

                    displayInput.value = '';
                    hiddenInput.value = '';
                    changeAmount.innerHTML = '';
                    cashOutput.innerHTML = '';
                }
            });

            const minus = element.querySelector("#minus");
            minus.addEventListener("click", (e) => {
                e.stopPropagation();
                if (quantity == 1) {
                    quantity -= 1;
                    click -= 1;
                    element.setAttribute("data-quantity", quantity);
                    amountDisplay.innerHTML = quantity;
                    element.style.border = "none";

                    itemDetail.removeChild(document.querySelector(`tr[data-id="${itemId}"]`));

                    input.removeChild(document.querySelector(`input[comodity="${itemId}"]`));
                    input.removeChild(document.querySelector(`input[quantity="${itemId}"]`));
                    input.removeChild(document.querySelector(`input[price="${itemId}"]`));
                    input.removeChild(document.querySelector(`input[subtotal="${itemId}"]`));

                    totalPrice = temporaryTotal - price;
                    temporaryTotal = totalPrice;
                    totalDisplay.innerHTML = totalPrice.toLocaleString("id-ID");
                    displayInput.value = '';
                    hiddenInput.value = '';
                    changeAmount.innerHTML = '';
                    cashOutput.innerHTML = '';
                } else if (quantity > 0) {
                    quantity -= 1;
                    click -= 1;
                    element.setAttribute("data-quantity", quantity);
                    amountDisplay.innerHTML = quantity;

                    document.querySelector(`input[quantity="${itemId}"]`).setAttribute("value", quantity);
                    document.querySelector(`.quantity[data-id="${itemId}"]`).innerHTML = quantity;

                    totalPrice = temporaryTotal - price;
                    temporaryTotal = totalPrice;
                    totalDisplay.innerHTML = totalPrice.toLocaleString("id-ID");
                    
                    let currentSubtotal = document.querySelector(`input[subtotal="${itemId}"]`);
                    if(currentSubtotal) currentSubtotal.setAttribute("value", quantity * price);

                    displayInput.value = '';
                    hiddenInput.value = '';
                    changeAmount.innerHTML = '';
                    cashOutput.innerHTML = '';
                }
            });
        });

        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        displayInput.addEventListener("input", function () {
            let raw = this.value.replace(/\D/g, "");
            hiddenInput.value = raw;
            this.value = raw ? formatRupiah(raw) : "";

            let cash = parseInt(raw || 0);
            if (cash < temporaryTotal) {
                cashOutput.innerHTML = formatRupiah(raw);
                changeAmount.innerHTML = "Belum cukup";
            } else {
                let kembali = cash - temporaryTotal;
                changeAmount.innerHTML = `Rp ${formatRupiah(kembali)}`;
                cashOutput.innerHTML = `Rp ${formatRupiah(raw)}`;
            }
        });

        const countBtn = document.querySelector(".count-btn");
        countBtn.addEventListener("click", (event) => {
            event.preventDefault();
            event.stopPropagation();
            let raw = displayInput.value.replace(/\D/g, "");
            if (raw) {
                cashOutput.innerHTML = `Rp ${formatRupiah(raw)}`;
                let kembali = raw - temporaryTotal;
                changeAmount.innerHTML = kembali >= 0 ? `Rp ${kembali.toLocaleString("id-ID")}` : "Uang Kurang";
            }
        });

        formElement.addEventListener('submit', function(e) {
            if (temporaryTotal === 0) {
                e.preventDefault();
                alert("Keranjang masih kosong!");
                return;
            }
            if (!hiddenInput.value || parseInt(hiddenInput.value) < temporaryTotal) {
                e.preventDefault();
                alert("Jumlah uang belum cukup untuk membayar total belanjaan!");
                return;
            }

            const grandTotalInput = document.createElement("input");
            grandTotalInput.type = "hidden";
            grandTotalInput.name = "total_amount";
            grandTotalInput.value = temporaryTotal;
            input.appendChild(grandTotalInput);
        });
    });
</script>

<?php require '../layout/footer.php' ?>
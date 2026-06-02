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

$active_page = 'komoditas';
require '../layout/header.php';
?>

<div class="container">
    <div class="row gy-3 mt-2">
        <div class="col-md-8 mt-0">
            <div class="card" style="background-color: var(--second); border: none;">
                <div class="card-body p-4">
                    <div class="row pb-3 align-items-center" style="z-index: 1000; position: relative;">
                        <div class="col-10 d-flex align-items-center gap-2 scroll-horizontal">
                            <button class="filter-btn btn filter-btn-active" data-value="all">all</button>
                            <?php foreach ($comodityCategories as $category): ?>
                                <button class="filter-btn btn" data-value="<?= $category['id'] ?>">
                                    <?= htmlspecialchars($category['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <div class="col-2 text-end">
                            <button class="add btn btn-first" style="white-space: nowrap;">Add +</button>
                        </div>
                    </div>
                    
                    <div class="scroll-card" style="height: 70vh; max-height: 70vh;">
                        <div class="row g-3 position-relative">
                            <?php foreach ($comodities as $item): ?>
                                <div class="col-md-4 item-col" data-category="<?= $item['comodity_category_id'] ?>">
                                    <div class="item" style="background-image: url('../assets/<?= htmlspecialchars($item['images']) ?>')">
                                        <div class="item-info">
                                            <div>
                                                <div class="fs-6"><?= htmlspecialchars($item['name']) ?></div>
                                                <div class="fs-6">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                            </div>
                                            <div class="action align-self-end">
                                                <img src="../assets/edit.png" height="35" class="edit rounded-circle"
                                                    data-id="<?= $item['id'] ?>" 
                                                    data-name="<?= htmlspecialchars($item['name']) ?>"
                                                    data-stock="<?= $item['stock'] ?>" 
                                                    data-price="<?= $item['price'] ?>"
                                                    data-category="<?= $item['comodity_category_id'] ?>" alt="Edit">
                                                <img src="../assets/delete.png" height="35" class="delete rounded-circle"
                                                    data-id="<?= $item['id'] ?>" 
                                                    data-name="<?= htmlspecialchars($item['name']) ?>"
                                                    data-stock="<?= $item['stock'] ?>" 
                                                    data-price="<?= $item['price'] ?>"
                                                    data-category="<?= $item['comodity_category_id'] ?>" alt="Delete">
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
        
        <div class="col-md-4 mt-0">
            <div class="card p-1" style="background-color: var(--second); border: none; height: 100%;">
                <div class="card-body p-2 scroll-card">
                    <div class="card border-0" style="background-color: transparent;">
                        <div class="card-body d-flex flex-column p-4">
                            
                            <?php if(isset($_SESSION['msg'])): ?>
                                <div class="alert alert-success p-2 text-center">
                                    <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST" id="crud-form" enctype="multipart/form-data">
                                <input type="hidden" name="id" id="item_id">
                                
                                <div class="mb-3 custom-file-input">
                                    <input type="file" name="images" id="images" class="form-control" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="fw-bold mb-1" style="color: var(--first);">Name</label>
                                    <input type="text" name="name" id="name" class="form-control crud-input" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="fw-bold mb-1" style="color: var(--first);">Price</label>
                                    <input type="number" name="price" id="price" class="form-control crud-input" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="stock" class="fw-bold mb-1" style="color: var(--first);">Stock</label>
                                    <input type="number" name="stock" id="stock" class="form-control crud-input" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="comodity_category_id" class="fw-bold mb-1" style="color: var(--first);">Category</label>
                                    <select name="comodity_category_id" id="comodity_category_id" class="form-select crud-input" disabled>
                                        <option value="" disabled selected>Pilih Kategori...</option>
                                        <?php foreach ($comodityCategories as $category): ?>
                                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="alert alert-info p-2 mt-4 alert-info-box" style="background-color: #d1ecf1; color: #0c5460; border: none;">
                                    <p class="text-center m-0">Pilih aksi terlebih dahulu<br>(Add, Edit, atau Delete)</p>
                                </div>
                                <button type="submit" class="btn btn-first mt-4 submit-btn w-100 d-none">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const addItem = document.querySelector(".add");
    const editItem = document.querySelectorAll(".edit");
    const deleteItem = document.querySelectorAll(".delete");

    // form elemet
    const form = document.getElementById("crud-form");
    const id = document.getElementById("item_id");
    const name = document.getElementById("name");
    const price = document.getElementById("price");
    const stock = document.getElementById("stock");
    const category = document.getElementById("comodity_category_id");
    const images = document.getElementById("images");
    
    const submitBtn = document.querySelector(".submit-btn");
    const alertInfo = document.querySelector(".alert-info-box");

    // add function
    addItem.addEventListener("click", () => {
        form.setAttribute("action", "proses-komoditas.php?aksi=add");

        name.required = true;
        price.required = true;
        stock.required = true;
        category.required = true;
        images.required = false;

        name.removeAttribute("disabled");
        price.removeAttribute("disabled");
        stock.removeAttribute("disabled");
        category.removeAttribute("disabled");
        images.removeAttribute("disabled");

        id.value = "";
        name.value = "";
        price.value = "";
        stock.value = "";
        category.value = "";
        images.value = "";

        alertInfo.classList.add("d-none");
        submitBtn.classList.remove("d-none");
        submitBtn.innerHTML = "Add Commodities";
    });

    // edit function
    editItem.forEach((element) => {
        element.addEventListener("click", () => {
            form.setAttribute("action", "proses-komoditas.php?aksi=edit");

            name.removeAttribute("disabled");
            price.removeAttribute("disabled");
            stock.removeAttribute("disabled");
            category.removeAttribute("disabled");
            images.removeAttribute("disabled");

            name.required = true;
            price.required = true;
            stock.required = true;
            category.required = true;
            images.required = false;

            id.value = element.getAttribute("data-id");
            name.value = element.getAttribute("data-name");
            price.value = element.getAttribute("data-price");
            stock.value = element.getAttribute("data-stock");
            category.value = element.getAttribute("data-category");

            alertInfo.classList.add("d-none");
            submitBtn.classList.remove("d-none");
            submitBtn.innerHTML = "Edit Commodities";
            submitBtn.classList.replace("btn-danger", "btn-first");
        });
    });

    // delete function
    deleteItem.forEach((element) => {
        element.addEventListener("click", () => {
            form.setAttribute("action", "proses-komoditas.php?aksi=delete");

            name.disabled = true;
            price.disabled = true;
            stock.disabled = true;
            category.disabled = true;
            images.disabled = true;

            name.removeAttribute("required");
            price.removeAttribute("required");
            stock.removeAttribute("required");
            category.removeAttribute("required");
            images.removeAttribute("required");

            id.value = element.getAttribute("data-id");
            name.value = element.getAttribute("data-name");
            price.value = element.getAttribute("data-price");
            stock.value = element.getAttribute("data-stock");
            category.value = element.getAttribute("data-category");

            alertInfo.classList.add("d-none");
            submitBtn.classList.remove("d-none");
            submitBtn.innerHTML = "Delete Commodities";
            
            submitBtn.classList.add("btn-danger");
            submitBtn.classList.remove("btn-first");
        });
    });

    // filter
    const filterBtns = document.querySelectorAll(".filter-btn");
    const items = document.querySelectorAll(".item-col");

    filterBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const selectedCategory = btn.dataset.value;

            document.querySelector(".filter-btn-active")?.classList.remove("filter-btn-active");
            btn.classList.add("filter-btn-active");

            items.forEach((item) => {
                const itemCategory = item.dataset.category;
                if (selectedCategory === "all" || itemCategory === selectedCategory) {
                    item.classList.remove("hide");
                } else {
                    item.classList.add("hide");
                }
            });
        });
    });
});
</script>
<?php require '../layout/footer.php' ?>
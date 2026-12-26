
<?php
ob_start();

$products = $products ?? [];
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    .dt-buttons {
        display: block !important;
        width: 100% !important;
        text-align: right !important;
        margin-bottom: 12px !important;
    }

    .dataTables_filter {
        display: block !important;
        width: 100% !important;
        float: none !important;
        text-align: right !important;
        margin-bottom: 15px !important;
    }

    .dataTables_filter label {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center;
        gap: 10px;
    }

    .dataTables_filter input {
        margin-left: 0 !important;
    }
</style>

<!-- Page Header -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>

<!-- Product Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= isset($aproduct) ? 'Edit Product' : 'Product Form' ?>
                </h5>

                <small class="text-muted">
                    Fill in the details of a product
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>"
              method="post"
              enctype="multipart/form-data"
              class="needs-validation"
              novalidate>

            <div class="row g-3">

                <?php if (isset($aproduct)): ?>
                    <input type="hidden"
                           name="original_product_num"
                           value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
                <?php endif; ?>

                <!-- Product ID -->
                <div class="col-md-3">
                    <label for="pid" class="form-label">
                        Product ID <span class="text-danger">*</span>
                    </label>

                    <input name="product_num"
                           id="pid"
                           type="text"
                           class="form-control"
                           placeholder="Enter Product ID"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the Product ID.
                    </div>
                </div>

                <!-- Product Name -->
                <div class="col-md-3">
                    <label for="name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>

                    <input name="product_name"
                           id="name"
                           type="text"
                           class="form-control"
                           placeholder="Enter Product Name"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the Product Name.
                    </div>
                </div>

                <!-- Price -->
                <div class="col-md-3">
                    <label for="price" class="form-label">
                        Price <span class="text-danger">*</span>
                    </label>

                    <input name="product_price"
                           id="price"
                           type="number"
                           class="form-control"
                           placeholder="Enter Price"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : '' ?>"
                           required
                           min="0"
                           step="0.01">

                    <div class="invalid-feedback">
                        Please enter a valid price.
                    </div>
                </div>

                <!-- Brand -->
                <div class="col-md-3">
                    <label for="brand" class="form-label">
                        Brand <span class="text-danger">*</span>
                    </label>

                    <?php
                    $brands = ['Torriden', 'Hada Labo', 'Garnier', 'Watsons'];
                    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                    ?>

                    <select name="product_brand"
                            id="brand"
                            class="form-select"
                            required>

                        <option value="">Select Brand</option>

                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>"
                                <?= $selectedBrand === $brand ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <div class="invalid-feedback">
                        Please select a Brand.
                    </div>
                </div>

                <!-- Condition -->
                <div class="col-md-3">
                    <label for="condition" class="form-label">
                        Condition <span class="text-danger">*</span>
                    </label>

                    <?php
                    $conditions = ['New', 'Used'];
                    $selectedCondition = $aproduct['fld_product_condition'] ?? '';
                    ?>

                    <select name="product_condition"
                            id="condition"
                            class="form-select"
                            required>

                        <option value="">Select Condition</option>

                        <?php foreach ($conditions as $condition): ?>
                            <option value="<?= htmlspecialchars($condition) ?>"
                                <?= $selectedCondition === $condition ? 'selected' : '' ?>>
                                <?= htmlspecialchars($condition) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <div class="invalid-feedback">
                        Please select a Condition.
                    </div>
                </div>

                <!-- Year -->
                <div class="col-md-3">
                    <label for="year" class="form-label">
                        Year <span class="text-danger">*</span>
                    </label>

                    <input name="product_year"
                           id="year"
                           type="number"
                           class="form-control"
                           placeholder="Enter Year"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_year']) : '' ?>"
                           required
                           min="2000">

                    <div class="invalid-feedback">
                        Please enter a valid Year.
                    </div>
                </div>

                <!-- Quantity -->
                <div class="col-md-3">
                    <label for="quantity" class="form-label">
                        Quantity <span class="text-danger">*</span>
                    </label>

                    <input name="product_quantity"
                           id="quantity"
                           type="number"
                           class="form-control"
                           placeholder="Enter Quantity"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : '' ?>"
                           required
                           min="0">

                    <div class="invalid-feedback">
                        Please enter a valid Quantity.
                    </div>
                </div>

                <!-- Product Image Upload -->
                <div class="col-md-6">
                    <label for="product_image" class="form-label">
                        Product Image

                        <?php if (!isset($aproduct)): ?>
                            <span class="text-danger">*</span>
                        <?php endif; ?>
                    </label>

                    <input name="product_image"
                           id="product_image"
                           type="file"
                           class="form-control"
                           
                           <?= !isset($aproduct) ? 'required' : '' ?>>

                    <small class="text-muted">
                        Accepted formats: JPG, JPEG, PNG, GIF and WEBP.

                        <?php if (isset($aproduct)): ?>
                            Leave empty to keep the existing image.
                        <?php endif; ?>
                    </small>

                    <!-- Existing Image Preview -->
                    <?php if (isset($aproduct) && !empty($aproduct['fld_product_image'])): ?>
                        <div class="mt-3">
                            <p class="mb-2">Current Image:</p>

                            <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($aproduct['fld_product_image']) ?>"
                                 alt="Current product image"
                                 class="img-thumbnail"
                                 style="width: 120px; height: 120px; object-fit: contain;">
                        </div>
                    <?php endif; ?>

                </div>

            </div>

            <hr class="mt-4 mb-3">

            <!-- Form Buttons -->
            <div>
                <button type="submit"
                        name="<?= isset($aproduct) ? 'update' : 'create' ?>"
                        class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    <?= isset($aproduct) ? 'Update' : 'Create' ?>

                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Clear
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Product List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>

                <small class="text-muted">
                    View and manage all products in the inventory
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($products) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="productsTable" class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($products as $product): ?>

                        <tr>

                            <!-- Product ID -->
                            <td>
                                <?= htmlspecialchars($product['fld_product_num']) ?>
                            </td>

                            <!-- Product Name -->
                            <td>
                                <?= htmlspecialchars($product['fld_product_name']) ?>
                            </td>

                            <!-- Price -->
                            <td>
                                RM<?= number_format((float)$product['fld_product_price'], 2) ?>
                            </td>

                            <!-- Brand -->
                            <td>
                                <?= htmlspecialchars($product['fld_product_brand']) ?>
                            </td>

                            <!-- Product Image -->
                            <td>
                                <?php if (!empty($product['fld_product_image'])): ?>

                                    <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image']) ?>"
                                         alt="Product image"
                                         class="img-thumbnail"
                                         style="width: 60px; height: 60px; object-fit: contain;">

                                <?php else: ?>

                                    <span class="text-muted">No image</span>

                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td>

                                <a href="<?= BASE_URL ?>productcontroller/edit/<?= htmlspecialchars($product['fld_product_num']) ?>"
                                   class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="#"
                                   class="btn btn-sm btn-info text-white"
                                   data-bs-toggle="modal"
                                   data-bs-target="#imageModal"
                                   data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                   data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">

                                    <i class="bi bi-image"></i>
                                </a>

                                <a href="<?= BASE_URL ?>productcontroller/delete/<?= htmlspecialchars($product['fld_product_num']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure to delete?');">

                                    <i class="bi bi-trash"></i>
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

<!-- Product Image Modal -->
<div class="modal fade"
     id="imageModal"
     tabindex="-1"
     aria-labelledby="imageModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">
                    Product Image
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body text-center">

                <img id="modalImage"
                     src=""
                     alt="Product image"
                     class="img-fluid rounded"
                     style="max-height: 70vh;">

                <p id="modalNoImage" class="text-muted d-none mt-3">
                    No image available for this product.
                </p>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Product Image Modal Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageModal = document.getElementById('imageModal');

    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {

            modalImage.src = '<?= BASE_URL ?>images/' + encodeURIComponent(imageFile);
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');

        } else {

            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');

        }

    });

});
</script>

<!-- DataTables Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<!-- DataTables Initialization -->
<script>
$(document).ready(function () {

    $('#productsTable').DataTable({

        pageLength: 10,

        lengthMenu: [5, 10, 25, 50],

        order: [[0, 'asc']],

        dom:
            "<'row'<'col-12'B>>" +
            "<'row'<'col-12'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",

        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel me-1"></i> Export Excel',
                className: 'btn btn-success btn-sm',
                title: 'Products',

                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            }
        ],

        columnDefs: [
            {
                targets: 5,
                orderable: false,
                searchable: false
            }
        ],

        language: {
            search: 'Search:',
            emptyTable: 'No products found',
            zeroRecords: 'No matching products found'
        }

    });

});
</script>

<!-- Toast Message -->
<?php if (!empty($flash)): ?>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="productToast"
             class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
             role="alert"
             aria-live="assertive"
             aria-atomic="true">

            <div class="d-flex">

                <div class="toast-body">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>

                <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close">
                </button>

            </div>

        </div>
    </div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('productToast');

    if (toastEl) {

        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });

        toast.show();
    }

});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>

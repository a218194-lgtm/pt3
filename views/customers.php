
<?php
ob_start();
$customers = $customers ?? [];
?>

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

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($acustomer) ? 'Edit Customer' : 'Customer Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>customercontroller/<?= isset($acustomer) ? 'update' : 'save' ?>"
              method="post"
              class="needs-validation"
              novalidate>

            <div class="row g-3">

                <?php if (isset($acustomer)): ?>
                    <input type="hidden"
                           name="original_customer_num"
                           value="<?= htmlspecialchars($acustomer['fld_customer_num']) ?>">
                <?php endif; ?>

                <div class="col-md-4">
                    <label for="customer_num" class="form-label">
                        Customer ID
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <input type="text"
                           name="customer_num"
                           id="customer_num"
                           class="form-control"
                           placeholder="Enter Customer ID"
                           value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_num']) : '' ?>"
                           <?= isset($acustomer) ? 'readonly' : '' ?>
                           required>

                    <div class="invalid-feedback">
                        Please enter the Customer ID.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="customer_name" class="form-label">
                        Name
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <input type="text"
                           name="customer_name"
                           id="customer_name"
                           class="form-control"
                           placeholder="Enter Customer Name"
                           value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_name']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the customer name.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="customer_gender" class="form-label">
                        Gender
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <select name="customer_gender"
                            id="customer_gender"
                            class="form-control"
                            required>

                        <option value="">Select Gender</option>

                        <option value="Male"
                            <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Male') ? 'selected' : '' ?>>
                            Male
                        </option>

                        <option value="Female"
                            <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Female') ? 'selected' : '' ?>>
                            Female
                        </option>

                    </select>

                    <div class="invalid-feedback">
                        Please select a gender.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="customer_phone" class="form-label">
                        Phone Number
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <input type="text"
                           name="customer_phone"
                           id="customer_phone"
                           class="form-control"
                           placeholder="Enter Phone Number"
                           value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_phone']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the phone number.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="register_date" class="form-label">
                        Register Date
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>

                    <input type="date"
                           name="register_date"
                           id="register_date"
                           class="form-control"
                           value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_register_date'] ?? '') : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please select the register date.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit"
                        name="<?= isset($acustomer) ? 'update' : 'create' ?>"
                        class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    <?= isset($acustomer) ? 'Update' : 'Create' ?>
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Clear
                </button>
            </div>

        </form>

    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Customer List
                </h5>

                <small class="text-muted">
                    View and manage all registered customers
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($customers) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="customersTable" class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone Number</th>
                        <th>Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($customers as $customer): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($customer['fld_customer_num']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['fld_customer_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['fld_customer_gender']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['fld_customer_phone']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['fld_customer_register_date'] ?? '') ?>
                            </td>

                            <td>
                                <a href="<?= BASE_URL ?>customercontroller/edit/<?= urlencode($customer['fld_customer_num']) ?>"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="<?= BASE_URL ?>customercontroller/delete/<?= urlencode($customer['fld_customer_num']) ?>"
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

<?php if (!empty($flash)): ?>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="customerToast"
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

<!-- DataTables Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function () {

    $('#customersTable').DataTable({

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
                title: 'Customers',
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
            emptyTable: 'No customers found',
            zeroRecords: 'No matching customers found'
        }

    });

});
</script>

<!-- Toast Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('customerToast');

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

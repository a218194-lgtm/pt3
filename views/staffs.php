
<?php
ob_start();
$staffs = $staffs ?? [];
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
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staffs</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= isset($astaff) ? 'Edit Staff' : 'Staff Form' ?>
                </h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>"
              method="post"
              class="needs-validation"
              novalidate>

            <div class="row g-3">

                <?php if (isset($astaff)): ?>
                    <input type="hidden"
                           name="original_staff_num"
                           value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
                <?php endif; ?>

                <!-- Staff ID -->
                <div class="col-md-6">
                    <label for="staff_num" class="form-label">
                        Staff ID <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="staff_num"
                           id="staff_num"
                           class="form-control"
                           placeholder="Enter Staff ID"
                           value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>"
                           <?= isset($astaff) ? 'readonly' : '' ?>
                           required>

                    <div class="invalid-feedback">Please enter the Staff ID.</div>
                </div>

                <!-- Staff Name -->
                <div class="col-md-6">
                    <label for="staff_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="staff_name"
                           id="staff_name"
                           class="form-control"
                           placeholder="Enter Staff Name"
                           value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>"
                           required>

                    <div class="invalid-feedback">Please enter the staff name.</div>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label for="staff_phone" class="form-label">
                        Phone Number <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="staff_phone"
                           id="staff_phone"
                           class="form-control"
                           placeholder="Enter Phone Number"
                           value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>"
                           required>

                    <div class="invalid-feedback">Please enter the phone number.</div>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label for="staff_email" class="form-label">
                        Email Address <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                           name="staff_email"
                           id="staff_email"
                           class="form-control"
                           placeholder="Enter Email Address"
                           value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>"
                           required>

                    <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>

                <!-- Username -->
                <div class="col-md-6">
                    <label for="staff_username" class="form-label">
                        Username <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="staff_username"
                           id="staff_username"
                           class="form-control"
                           placeholder="Enter Username"
                           value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_username'] ?? '') : '' ?>"
                           required>

                    <div class="invalid-feedback">Please enter a username.</div>
                </div>

                <!-- Password -->
                <div class="col-md-6">
                    <label for="staff_password" class="form-label">
                        Password
                        <?php if (!isset($astaff)): ?>
                            <span class="text-danger">*</span>
                        <?php endif; ?>
                    </label>

                    <input type="password"
                           name="staff_password"
                           id="staff_password"
                           class="form-control"
                           placeholder="<?= isset($astaff) ? 'Leave blank to keep current password' : 'Enter Password' ?>"
                           <?= isset($astaff) ? '' : 'required' ?>>

                    <div class="invalid-feedback">Please enter a password.</div>

                    <?php if (isset($astaff)): ?>
                        <small class="text-muted">
                            Leave blank if you do not want to change the password.
                        </small>
                    <?php endif; ?>
                </div>

                <!-- Role -->
                <div class="col-md-6">
                    <label for="staff_role" class="form-label">
                        Role <span class="text-danger">*</span>
                    </label>

                    <select name="staff_role"
                            id="staff_role"
                            class="form-select"
                            required>

                        <option value="">Select Role</option>

                        <option value="Admin"
                            <?= (isset($astaff) && ($astaff['fld_staff_role'] ?? '') == 'Admin') ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="Normal Staff"
                            <?= (isset($astaff) && ($astaff['fld_staff_role'] ?? '') == 'Normal Staff') ? 'selected' : '' ?>>
                            Normal Staff
                        </option>

                    </select>

                    <div class="invalid-feedback">Please select a staff role.</div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit"
                        name="<?= isset($astaff) ? 'update' : 'create' ?>"
                        class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    <?= isset($astaff) ? 'Update' : 'Create' ?>
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Staff List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all registered staff</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($staffs) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="staffsTable" class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($staffs as $staff): ?>

                        <tr>
                            <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>

                            <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>

                            <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>

                            <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>

                            <td><?= htmlspecialchars($staff['fld_staff_username'] ?? '') ?></td>

                            <td>
                                <?php if (($staff['fld_staff_role'] ?? '') == 'Admin'): ?>
                                    <span class="badge bg-primary">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Normal Staff</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?= BASE_URL ?>staffcontroller/edit/<?= urlencode($staff['fld_staff_num']) ?>"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="<?= BASE_URL ?>staffcontroller/delete/<?= urlencode($staff['fld_staff_num']) ?>"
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

<!-- Toast Notification -->
<?php if (!empty($flash)): ?>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="staffToast"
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

    $('#staffsTable').DataTable({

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
                title: 'Staffs',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            }
        ],

        columnDefs: [
            {
                targets: 6,
                orderable: false,
                searchable: false
            }
        ],

        language: {
            search: 'Search:',
            emptyTable: 'No staff found',
            zeroRecords: 'No matching staff found'
        }

    });

});
</script>

<!-- Toast Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('staffToast');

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

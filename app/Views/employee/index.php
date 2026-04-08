<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/dataTables.bootstrap5.min.css') ?>">

    <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/bootstrap/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/bootstrap/js/dataTables.bootstrap5.min.js') ?>"></script>

    <script src="<?= base_url('assets/js/employee.js') ?>"></script>

    <script>
        var storeUrl = "<?= base_url('employee/store') ?>";
        var deleteUrl = "<?= base_url('employee/delete') ?>";
        var updateUrl = "<?= base_url('employee/update') ?>";
    </script>
    
</head>
<body>
    <nav class="navbar navbar-expand-lg shadow">
        <div class="container">
            <a class="navbar-brand fw-bold"><i class="bi bi-people-fill me-2"></i>Employee System</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-bold">

                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/employee_crud">
                            <i class="bi bi-house-door-fill me-1"></i> Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/employee_crud/employee">
                            <i class="bi bi-person-badge-fill me-1"></i> Employees
                        </a>
                    </li>

                    <?php if(session()->get('logged_in')) { ?>
                        <div class="px-2">
                            <a href="<?= base_url('logout') ?>" class="btn btn-danger">
                            Logout
                            </a>
                        </div>
                    <?php } ?>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        

        <?php if(!empty($employees)) { ?>
            <div class="card shadow-sm border-0 mb-4" style="max-width:700px;margin:auto;">
                <div class="card-body text-center">
                    <h2 class="text-primary mb-3">Employee Management System</h2>
                    <p class="text-muted">
                        Manage your employees in a simple and efficient way.
                        You can add new employees, update their information,
                        and remove records when needed.
                    </p>
                </div>
            </div>
            <?php if(session()->get('role') == 'admin') { ?>
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                        Add Employee
                    </button>
                </div>
            <?php } ?>

            <!-- Employee Table -->
            <table class="table table-bordered text-center" id="employeeTable">
                <thead class="table-dark">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Designation</th>
                        <th>Contact</th>
                        <th>City</th>
                        <?php if(session()->get('role') == 'admin') { ?>
                            <th>Action</th>
                        <?php } ?>
                    </tr>
                </thead>

                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach($employees as $emp): ?>
                    <tr data-id="<?= $emp['employee_id'] ?>">
                        <td class="serial"><?= $i++ ?></td>
                        <td><?= $emp['first_name'].' '.$emp['last_name'] ?></td>
                        <td><?= $emp['user_name'] ?></td>
                        <td><?= $emp['email_id'] ?></td>
                        <td><?= $emp['desigination'] ?></td>
                        <td><?= $emp['contact_no'] ?></td>
                        <td><?= $emp['city'] ?></td>
                        <?php if(session()->get('role') == 'admin') { ?>

                            <td>
                                <button 
                                    class="btn btn-warning btn-sm editBtn"
                                    data-id="<?= $emp['employee_id'] ?>"
                                    data-first="<?= $emp['first_name'] ?>"
                                    data-last="<?= $emp['last_name'] ?>"
                                    data-age="<?= $emp['age'] ?>"
                                    data-email="<?= $emp['email_id'] ?>"
                                    data-des="<?= $emp['desigination'] ?>"
                                    data-contact="<?= $emp['contact_no'] ?>"
                                    data-city="<?= $emp['city'] ?>"
                                >
                                    Update
                                </button>

                                <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                            </td>

                        <?php } ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php } else { ?>

            <div class="text-center mt-5">

            <?php if(session()->get('role') == 'admin') { ?>

                <!-- Admin Welcome Page -->

                <h1 class="text-primary mb-3">
                    Welcome to Employee Management
                </h1>

                <p class="text-muted mb-4" style="max-width:600px;margin:auto;">
                    Here you can manage your employees easily.  
                    Add new employees, update their details, or delete records anytime.  
                    This system helps you organize employee information efficiently.
                </p>

                <div class="mt-4">
                    <button type="button" class="btn btn-lg btn-success px-5"
                        data-bs-toggle="modal"
                        data-bs-target="#addEmployeeModal">
                        Add Employee
                    </button>
                </div>

            <?php } else { ?>

                <!-- Member View -->

                <h2 class="text-secondary mb-3">
                    No Employee Records Found
                </h2>

                <p class="text-muted" style="max-width:600px;margin:auto;">
                    Currently there are no employee records available in the system.
                    As a member, you can only view employee information.
                    Please contact the administrator and request them to add employee
                    records so that you can view the details here.
                </p>

            <?php } ?>

            </div>

        <?php } ?>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEmployeeModalLabel">Add Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="employeeForm">
                    <div class="row g-2">
                        <input type="hidden" name="employee_id" id="employee_id">
                        <div class="col-md-6"><input type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name" required></div>
                        <div class="col-md-6"><input type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name" required></div>
                        <div class="col-md-4"><input type="number" id="age" name="age" class="form-control" placeholder="Age" required></div>
                        <div class="col-md-4"><input type="email" id="email_id" name="email_id" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-4"><input type="text" id="desigination" name="desigination" class="form-control" placeholder="Designation"></div>
                        <div class="col-md-6"><input type="text" id="contact_no" name="contact_no" class="form-control" placeholder="Contact No"></div>
                        <div class="col-md-6"><input type="text" id="city" name="city" class="form-control" placeholder="City"></div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
                <div id="formMessage" class="mt-2"></div>
            </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <h5>Are you sure you want to delete this employee?</h5>
                <p class="text-muted">This action cannot be undone.</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>

            </div>
        </div>
    </div>

</body>
</html>
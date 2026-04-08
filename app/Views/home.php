<!DOCTYPE html>
<html>
<head>

<title>Employee Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/employee.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap-icons.css') ?>">

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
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
                        <a href="<?= base_url('employee') ?>" class="btn btn-success">
                            Dashboard
                        </a>

                    </div>
                   
                <?php } else { ?>

                    <a href="<?= base_url('login') ?>" class="btn btn-primary">
                    Login
                    </a>

                <?php } ?>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-text">
                <h1>Employee Management System</h1>
                <p>
                Organize your workforce efficiently.  
                Add employees, update their information, track teams and manage everything in one place.
                </p>
                <a href="http://localhost/employee_crud/employee" class="btn btn-primary btn-lg mt-3">
                Manage Employees
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="<?= base_url('assets/images/employee.webp') ?>" class="img-fluid hero-img">
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Trusted by Leading Brands</h2>
        <div id="brandCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="brand-slider">
                            <div class="brand-track">
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo1.png') ?>" alt="Logo 1">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo2.png') ?>" alt="Logo 2">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo3.png') ?>" alt="Logo 3">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo4.png') ?>" alt="Logo 4">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo5.png') ?>" alt="Logo 5">
                                </div>
                                <!-- Repeat logos for smooth infinite scroll -->
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo1.png') ?>" alt="Logo 1">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo2.png') ?>" alt="Logo 2">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo3.png') ?>" alt="Logo 3">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo4.png') ?>" alt="Logo 4">
                                </div>
                                <div class="brand-item">
                                    <img src="<?= base_url('assets/images/logo5.png') ?>" alt="Logo 5">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 stat-box">
                <h1>500+</h1>
                <p>Employees Managed</p>
            </div>
            <div class="col-md-4 stat-box">
                <h1>50+</h1>
                <p>Teams Organized</p>
            </div>
            <div class="col-md-4 stat-box">
                <h1>100%</h1>
                <p>Efficient Management</p>
            </div>
        </div>
    </div>
</section>

<section class="container fade-in">
    <h2 class="text-center mt-5">Our Teams</h2>
    <div class="horizontal_tab_inner">
        <label id="label1">Marketing Team</label>
        <label id="label2">Sales Team</label>
        <label id="label3">Support Team</label>
        <label id="label4">Finance Team</label>
        <label id="label5">HR Team</label>
    </div>
</section>

<div class="container mb-5">
    <section class="hero-section mt-5 mb-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 col-md-12 text-center">
                    <img src="<?= base_url('assets/images/employers_image.png') ?>" alt="Employers"class="img-fluid hero-img">
                </div>
                <div class="col-lg-6 col-md-12">

                    <h6 class="text-uppercase fw-bold text-light">
                        Employee <span class="text-warning">Management</span> System
                    </h6>

                    <h3 class="fw-bold text-white mt-3">
                        Manage employee records easily and efficiently
                    </h3>

                    <p class="text-light mt-3">
                        Our Employee Management System helps you organize, update, and manage employee information in one place with a simple and efficient interface.
                    </p>

                    <a href="<?= base_url('employee') ?>" class="btn btn-warning mt-3 px-4 py-2 rounded-pill">
                        <i class="bi bi-people-fill"></i> View Employees
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<section class="info-section">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="info-box purple">
                    <h4>Easy Employee Management</h4>
                    <p>
                    Add, update and manage employee records quickly using a simple interface.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box blue">
                    <h4>Secure Data Storage</h4>
                    <p>
                    All employee information is organized and stored securely in one place.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box purple">
                    <h4>Fast & Efficient</h4>
                    <p>
                    Perform operations like search, update and delete instantly without delays.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="slice py-5 how-section">
    <div class="container">
        <div class="row mb-5 justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-success px-3 py-2">Simple Process</span>
                <h3 class="mt-4">How Employee Management Works</h3>
                <p class="lead mt-3">
                Our system helps you manage employee records quickly and efficiently. 
                Follow these simple steps to organize employee data in one place.
                </p>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 text-center">

                <img 
                src="<?= base_url('assets/images/employee_system.jpeg') ?>" 
                class="img-fluid step-img"
                alt="Employee System">

            </div>

            <div class="col-lg-6">
                <div class="step-box">
                    <div class="step-item">
                        <div class="step-number">01</div>
                        <div class="step-content">
                            <h5>Add Employees</h5>
                            <p>
                            Add employee details like name, designation, contact information 
                            and city using a simple form.
                            </p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">02</div>
                        <div class="step-content">
                            <h5>View Employee Records</h5>
                            <p>
                            All employees will appear in a professional table where you can 
                            search, sort and view employee details easily.
                            </p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">03</div>
                        <div class="step-content">
                            <h5>Update Information</h5>
                            <p>
                            Modify employee details anytime using the update option without 
                            refreshing the page.
                            </p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-number">04</div>
                        <div class="step-content">
                            <h5>Delete Employees</h5>
                            <p>
                            Remove employee records safely using confirmation before deleting 
                            from the database.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

</section>

<section class="container mt-5">
    <div class="row g-4 fade-in">
        <div class="col-12 col-sm-6 col-md-4 d-flex">
            <div class="feature-card text-center p-4 shadow-sm rounded w-100">
                <img src="<?= base_url('assets/images/add_icon.png') ?>" class="img-fluid" style="width: 30%;">
                <h4 class="mt-3">Add Employees</h4>
                <p>Quickly add employee records with name, contact and role.</p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 d-flex">
            <div class="feature-card text-center p-4 shadow-sm rounded w-100">
                <img src="<?= base_url('assets/images/edit_icon.png') ?>" class="img-fluid" style="width: 30%;">
                <h4 class="mt-3">Update Records</h4>
                <p>Edit employee information whenever required.</p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 d-flex">
            <div class="feature-card text-center p-4 shadow-sm rounded w-100">
                <img src="<?= base_url('assets/images/delete_icon.png') ?>" class="img-fluid" style="width: 30%;">
                <h4 class="mt-3">Delete Records</h4>
                <p>Remove employees safely with confirmation.</p>
            </div>
        </div>
    </div>
</section>

<footer class="text-center">
    <p>© 2026 Employee Management System</p>
    <p>Designed for efficient employee data management</p>
</footer>

<script>
    window.addEventListener("scroll",function(){
    document.querySelectorAll(".fade-in").forEach(function(el){
    var position=el.getBoundingClientRect().top;
    var screen=window.innerHeight;
    if(position<screen-100){
    el.classList.add("show");
    }
    });
    });
</script>

</body>
</html>
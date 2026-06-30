<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BCIS - Bakrie Construction Internal System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #f8f9fa;
        }

        .navbar {
            background: #ffffff;
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #0056b3);
            color: white;
            padding: 100px 0;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            color: rgba(255, 255, 255, .9);
        }

        .hero img {
            max-width: 100%;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: .3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #eaf2ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: auto;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
        }

        footer {
            background: #0b1d37;
            color: white;
            padding: 20px 0;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm sticky-top">
        <div class="container">
            <!-- Logo + Brand -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/images/logo.png"
                    alt="BCIS Logo"
                    width="45"
                    height="45"
                    class="me-2">
                <div class="d-flex flex-column">
                    <span class="fw-bold text-primary fs-5">BCIS</span>
                    <small class="text-muted" style="font-size:12px;">
                        Bakrie Construction Internal System
                    </small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                </ul>
                <a href="#" class="btn btn-primary ms-lg-3">
                    Login
                </a>
            </div>
        </div>
    </nav>
    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>BCIS</h1>
                    <h4 class="mb-3">
                        Bakrie Construction Internal System
                    </h4>
                    <p>
                        A centralized platform that provides employees with easy access to
                        IT services, company documents, departments, and internal information.
                    </p>
                    <a href="#" class="btn btn-light btn-lg mt-3">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login to System
                    </a>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <img src="https://cdn-icons-png.flaticon.com/512/9068/9068670.png"
                        width="420">
                </div>
            </div>
        </div>
    </section>
    <!-- About -->
    <section class="py-5 bg-white" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold">
                        About BCIS
                    </h2>
                    <p class="text-muted mt-3">
                        BCIS (Bakrie Construction Internal System) is an integrated internal
                        portal that helps employees access company services efficiently,
                        including IT Helpdesk, Documents, Departments, Employee Directory,
                        and Company Information.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow p-4">
                        <h4 class="text-primary">
                            Why BCIS?
                        </h4>
                        <hr>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Centralized Information
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Easy Document Access
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Integrated IT Support
                            </li>
                            <li class="list-group-item">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Secure Internal Platform
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Services -->
    <section class="py-5" id="services">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">
                    Our Services
                </h2>
                <p class="text-muted">
                    Everything you need in one internal platform.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>IT Helpdesk</h5>
                        <p class="text-muted">
                            Submit and monitor IT support tickets.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                        <h5>Documents</h5>
                        <p class="text-muted">
                            Access SOPs, forms, manuals, and company documents.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5>Departments</h5>
                        <p class="text-muted">
                            View departments and organizational information.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>Employees</h5>
                        <p class="text-muted">
                            Find employee contacts and directory information.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-megaphone"></i>
                        </div>
                        <h5>Announcements</h5>
                        <p class="text-muted">
                            Stay updated with company news and announcements.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <h5>Dashboard</h5>
                        <p class="text-muted">
                            Quick overview of company services and reports.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer>
        <div class="container text-center">

            <small class="text-light">
                © 2026 BCIS - Bakrie Construction Internal System.
            </small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
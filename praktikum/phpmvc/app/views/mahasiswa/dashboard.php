<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Mahasiswa - EduLMS</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */

        .sidebar {
    width: 250px;
    height: 100vh;
    background: #212529;
    position: fixed;
    top: 0;
    left: 0;
    padding: 20px;

    color: white;

    /* Mengaktifkan scroll */
    overflow-y: auto;
    overflow-x: hidden;
}
        .sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: #212529;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #6c757d;
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
}

        .sidebar .brand {
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 40px;
        }

        .sidebar a.menu-link {
            display: block;
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a.menu-link:hover,
        .sidebar a.menu-link.active {
            background: #0d6efd;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        /* CARD */

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .stat-icon {
            font-size: 35px;
            color: #0d6efd;
        }

        .course-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .course-card img {
            height: 170px;
            object-fit: cover;
        }

        .progress {
            height: 8px;
        }

        .section-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .activity-item {
            border-bottom: 1px solid #eee;
            padding: 12px 0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 15px 10px;
            }

            .sidebar .brand {
                font-size: 0;
                text-align: center;
            }

            .sidebar .brand i {
                font-size: 25px;
            }

            .sidebar .menu-text,
            .sidebar .sidebar-title {
                display: none;
            }

            .sidebar a.menu-link {
                text-align: center;
                padding: 12px 5px;
            }

            .sidebar a i {
                margin: 0;
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }

        }

    </style>

</head>

<body>


<!-- SIDEBAR -->

<div class="sidebar">

    <a href="#" class="brand">
        <i class="bi bi-mortarboard-fill"></i>
        <span class="menu-text">EduLMS</span>
    </a>


    <p class="text-secondary sidebar-title small">
        MENU UTAMA
    </p>

    <a href="#" class="menu-link active">
        <i class="bi bi-grid"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="#kursus" class="menu-link">
        <i class="bi bi-book"></i>
        <span class="menu-text">Kursus Saya</span>
    </a>

    <a href="#" class="menu-link">
        <i class="bi bi-search"></i>
        <span class="menu-text">Jelajahi Kursus</span>
    </a>

    <a href="#" class="menu-link">
        <i class="bi bi-journal-text"></i>
        <span class="menu-text">Tugas</span>
    </a>

    <a href="#" class="menu-link">
        <i class="bi bi-pencil-square"></i>
        <span class="menu-text">Kuis</span>
    </a>

    <a href="#" class="menu-link">
        <i class="bi bi-award"></i>
        <span class="menu-text">Sertifikat</span>
    </a>


    <p class="text-secondary sidebar-title small mt-4">
        PENGATURAN
    </p>

    <a href="#" class="menu-link">
        <i class="bi bi-person"></i>
        <span class="menu-text">Profil Saya</span>
    </a>

    <a href="#" class="menu-link">
        <i class="bi bi-gear"></i>
        <span class="menu-text">Pengaturan</span>
    </a>

    <a href="<?= BASEURL; ?>/logout/logout" class="menu-link">
        <i class="bi bi-box-arrow-left"></i>
        <span class="menu-text">Logout</span>
    </a>

</div>



<!-- MAIN CONTENT -->

<div class="main-content">


    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>

            <h5 class="mb-0 fw-bold">
                Dashboard Mahasiswa
            </h5>

            <small class="text-muted">
                Selamat datang di EduLMS
            </small>

        </div>


        <div class="d-flex align-items-center gap-3">

            <button class="btn btn-light position-relative">

                <i class="bi bi-bell fs-5"></i>

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    3
                </span>

            </button>


            <div class="d-flex align-items-center gap-2">

                <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=0D6EFD&color=fff"
                    width="40"
                    height="40"
                    class="rounded-circle">

                <div class="d-none d-md-block">

                    <strong>Budi Santoso</strong>

                    <small class="d-block text-muted">
                        Mahasiswa
                    </small>

                </div>

            </div>

        </div>

    </div>



    <!-- WELCOME -->

    <div class="mb-4">

        <h3 class="fw-bold">
            Halo, Budi Santoso!
        </h3>

        <p class="text-muted">
            Selamat belajar! Mari lanjutkan pembelajaran Anda hari ini.
        </p>

    </div>



    <!-- STATISTIK -->

    <div class="row g-4 mb-4">


        <div class="col-md-3 col-6">

            <div class="card stat-card">

                <i class="bi bi-book stat-icon"></i>

                <h3 class="fw-bold mt-3">
                    5
                </h3>

                <p class="text-muted mb-0">
                    Kursus Diikuti
                </p>

            </div>

        </div>


        <div class="col-md-3 col-6">

            <div class="card stat-card">

                <i class="bi bi-check-circle stat-icon text-success"></i>

                <h3 class="fw-bold mt-3">
                    2
                </h3>

                <p class="text-muted mb-0">
                    Kursus Selesai
                </p>

            </div>

        </div>


        <div class="col-md-3 col-6">

            <div class="card stat-card">

                <i class="bi bi-journal-check stat-icon text-warning"></i>

                <h3 class="fw-bold mt-3">
                    3
                </h3>

                <p class="text-muted mb-0">
                    Tugas Belum Selesai
                </p>

            </div>

        </div>


        <div class="col-md-3 col-6">

            <div class="card stat-card">

                <i class="bi bi-award stat-icon text-danger"></i>

                <h3 class="fw-bold mt-3">
                    2
                </h3>

                <p class="text-muted mb-0">
                    Sertifikat
                </p>

            </div>

        </div>


    </div>



    <!-- KURSUS SAYA -->

    <div id="kursus" class="mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="fw-bold">
                Kursus Saya
            </h4>

            <a href="#" class="btn btn-outline-primary btn-sm">
                Lihat Semua
            </a>

        </div>


        <div class="row g-4">


            <!-- KURSUS 1 -->

            <div class="col-lg-4 col-md-6">

                <div class="card course-card">

                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                        class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-primary">
                            Programming
                        </span>

                        <h5 class="fw-bold mt-3">
                            Web Programming
                        </h5>

                        <p class="text-muted small">
                            HTML, CSS, JavaScript dan PHP.
                        </p>

                        <div class="d-flex justify-content-between mb-2">

                            <small>Progress</small>

                            <small class="fw-bold">75%</small>

                        </div>

                        <div class="progress mb-3">

                            <div class="progress-bar"
                                style="width: 75%">
                            </div>

                        </div>

                        <a href="#" class="btn btn-primary w-100">
                            Lanjutkan Belajar
                        </a>

                    </div>

                </div>

            </div>



            <!-- KURSUS 2 -->

            <div class="col-lg-4 col-md-6">

                <div class="card course-card">

                    <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d"
                        class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-success">
                            Database
                        </span>

                        <h5 class="fw-bold mt-3">
                            Database MySQL
                        </h5>

                        <p class="text-muted small">
                            SQL, relasi tabel dan pengelolaan database.
                        </p>

                        <div class="d-flex justify-content-between mb-2">

                            <small>Progress</small>

                            <small class="fw-bold">50%</small>

                        </div>

                        <div class="progress mb-3">

                            <div class="progress-bar bg-success"
                                style="width: 50%">
                            </div>

                        </div>

                        <a href="#" class="btn btn-primary w-100">
                            Lanjutkan Belajar
                        </a>

                    </div>

                </div>

            </div>



            <!-- KURSUS 3 -->

            <div class="col-lg-4 col-md-6">

                <div class="card course-card">

                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71"
                        class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-warning text-dark">
                            Data Science
                        </span>

                        <h5 class="fw-bold mt-3">
                            Data Analytics
                        </h5>

                        <p class="text-muted small">
                            Analisis data dan visualisasi informasi.
                        </p>

                        <div class="d-flex justify-content-between mb-2">

                            <small>Progress</small>

                            <small class="fw-bold">30%</small>

                        </div>

                        <div class="progress mb-3">

                            <div class="progress-bar bg-warning"
                                style="width: 30%">
                            </div>

                        </div>

                        <a href="#" class="btn btn-primary w-100">
                            Lanjutkan Belajar
                        </a>

                    </div>

                </div>

            </div>


        </div>

    </div>



    <!-- AKTIVITAS DAN JADWAL -->

    <div class="row g-4">


        <!-- AKTIVITAS -->

        <div class="col-lg-7">

            <div class="section-card">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-clock-history text-primary"></i>
                    Aktivitas Terbaru
                </h5>


                <div class="activity-item">

                    <div class="d-flex justify-content-between">

                        <div>

                            <strong>Menyelesaikan Materi HTML</strong>

                            <small class="d-block text-muted">
                                Kursus Web Programming
                            </small>

                        </div>

                        <small class="text-muted">
                            2 jam lalu
                        </small>

                    </div>

                </div>


                <div class="activity-item">

                    <div class="d-flex justify-content-between">

                        <div>

                            <strong>Mengumpulkan Tugas SQL</strong>

                            <small class="d-block text-muted">
                                Kursus Database MySQL
                            </small>

                        </div>

                        <small class="text-muted">
                            Kemarin
                        </small>

                    </div>

                </div>


                <div class="activity-item">

                    <div class="d-flex justify-content-between">

                        <div>

                            <strong>Menyelesaikan Kuis PHP</strong>

                            <small class="d-block text-muted">
                                Kursus Web Programming
                            </small>

                        </div>

                        <small class="text-muted">
                            2 hari lalu
                        </small>

                    </div>

                </div>

            </div>

        </div>



        <!-- JADWAL -->

        <div class="col-lg-5">

            <div class="section-card">

                <h5 class="fw-bold mb-3">

                    <i class="bi bi-calendar-event text-primary"></i>
                    Jadwal Pembelajaran

                </h5>


                <div class="alert alert-primary">

                    <strong>Web Programming</strong>

                    <p class="mb-0 small">
                        Senin, 09.00 - 10.30 WIB
                    </p>

                </div>


                <div class="alert alert-success">

                    <strong>Database MySQL</strong>

                    <p class="mb-0 small">
                        Rabu, 10.00 - 11.30 WIB
                    </p>

                </div>


                <div class="alert alert-warning">

                    <strong>Data Analytics</strong>

                    <p class="mb-0 small">
                        Jumat, 13.00 - 14.30 WIB
                    </p>

                </div>

            </div>

        </div>


    </div>


    <!-- FOOTER -->

    <div class="text-center text-muted mt-5">

        <small>
            &copy; 2026 EduLMS. All Rights Reserved.
        </small>

    </div>


</div>


<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/bs.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Website Resmi SMKN 4 Tasikmalaya</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
        <div class="col-md-12">

            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
            <!-- Logo -->
                <a class="bg-body-tertiary" href="#">
                <img 
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJkvQJDORhn9bWfXCf-Pw1qahXKb0LmSuhCg&s" 
                    alt="Logo SMKN 4 Tasikmalaya" 
                    width="50px" height="50px"
                    class="d-inline-block align-text-top"
                    />
                </a>

            <!-- Toggle Button -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="d-flex justify-content-between">
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is("home") ? "active" :false}}" aria-current="page" href="/home">
                            Beranda
                        </a>
                    </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is("profil") ? "active" :false}}" href="/profil">
                        Profil Sekolah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is("ekstakuli") ? "active" :false}}" href="/ekstakuli">
                        Ekstrakurikuler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is("galeri") ? "active" :false}}" href="/galeri">
                        Galeri
                    </a>
                </li>
                </ul>

            </div>
            </div>
        </nav>
        </div>
            <!-- End Navbar -->

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
        <script src="js/bootstrap.bundle.min.js"></script>
    </body>
</html>

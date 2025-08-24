<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>@yield('title')</title>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <em>TechNotes – Farid’s Blog</em>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @guest
                    <a href="/masuk" class="btn btn-primary">Login</a>
                    @endguest
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <!-- Nama user -->
                            <span>{{ Auth::user()->username }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a href="{{ route('post') }}" class="dropdown-item">Add Post</a>
                            </li>
                            <li>
                                <a href="{{  route('logout') }}" class="dropdown-item">Logout</a>
                            </li>
                        </ul>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-dark text-light pt-5 pb-4 mt-5">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">
                <!-- Kolom 1 -->
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold text-primary">TechNotes – Farid’s Blog</h5>
                    <p>
                        Tulisan ringan tentang kehidupan sehari-hari, dirangkai oleh <b><a href="" class="text-white text-decoration-none">Farid Anggoro</a></b>.
                    </p>
                </div>
                <!-- Kolom 2 -->
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Menu</h6>
                    <p><a href="index.html" class="text-light text-decoration-none">Home</a></p>
                    <p><a href="about.html" class="text-light text-decoration-none">About</a></p>
                    <p><a href="contact.html" class="text-light text-decoration-none">Contact</a></p>
                    <p><a href="post.html" class="text-light text-decoration-none">Blog</a></p>
                    <p><a href="post.html" class="text-light text-decoration-none">Keluar</a></p>
                </div>
                <!-- Kolom 3 -->
                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Follow Me</h6>
                    <p><a href="#" class="text-light text-decoration-none">Facebook</a></p>
                    <p><a href="#" class="text-light text-decoration-none">Instagram</a></p>
                    <p><a href="#" class="text-light text-decoration-none">Twitter</a></p>
                    <p><a href="#" class="text-light text-decoration-none">GitHub</a></p>
                </div>
                <!-- Kolom 4 -->
                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h6 class="text-uppercase mb-4 fw-bold">Kontak</h6>
                    <p><i class="bi bi-house-fill"></i> Yogyakarta, Indonesia</p>
                    <p><i class="bi bi-envelope-fill"></i> farid@example.com</p>
                    <p><i class="bi bi-phone-fill"></i> +62 812 3456 7890</p>
                </div>
            </div>
            <hr class="my-3">
            <!-- Copyright -->
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; 2025 TechNotes – Farid’s Blog | Built with 🤖 by <strong>Farid Anggoro</strong></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- {{-- TinyMCE (WYSIWYG) --}} -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#content'))
            .catch(error => {
                console.error(error);
            });
    </script>
    @yield('scripts')

</body>

</html>
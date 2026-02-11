<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Blog')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />

</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="{{ route('home') }}">
            Blog System
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive"
                aria-expanded="false"
                aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarResponsive">


            <ul class="navbar-nav ms-auto py-4 py-lg-0">

    <li class="nav-item">
        <a class="nav-link px-lg-3 py-3 py-lg-4"
           href="{{ route('home') }}">
            Home
        </a>
    </li>

    @guest
        <li class="nav-item">
            <a class="nav-link px-lg-3 py-3 py-lg-4"
               href="{{ route('login') }}">
                Login
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link px-lg-3 py-3 py-lg-4"
               href="{{ route('register') }}">
                Register
            </a>
        </li>
    @endguest

    @auth
        <li class="nav-item">
            <a class="nav-link px-lg-3 py-3 py-lg-4"
               href="{{ route('user.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit"
                        class="nav-link px-lg-2 py-3 py-lg-4"
                        style="background:none;border:none;color:white">
                    Logout
                </button>
            </form>
        </li>
    @endauth

</ul>





        </div>
    </div>
</nav>

@yield('content')

<!-- Footer -->
<footer class="border-top mt-5">
    <div class="container px-4 px-lg-5">
        <div class="small text-center text-muted fst-italic">
            © {{ date('Y') }} Blog System
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('frontend/js/scripts.js') }}"></script>

</body>
</html>

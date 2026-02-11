<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'User Panel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
        }

        .navbar-brand {
            font-weight: bold;
        }

        footer {
            margin-top: 50px;
            padding: 15px;
            background: #212529;
            color: white;
            text-align: center;
        }
    </style>
</head>

<body>

    @include('user.layouts.header')

    <div class="container mt-5">
        @yield('content')
    </div>

    @include('user.layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

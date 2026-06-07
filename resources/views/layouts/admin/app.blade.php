<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Backoffice - @yield('title', ENV('APP_NAME'))</title>

	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('style')
</head>
<body>

    @include('layouts.partials.admin.navbar')
    @include('layouts.partials.admin.sidebar')

    <main class="content p-3 d-flex flex-column">
        <div class="flex-grow-1">
            @yield('content')
        </div>
    </main>

    <footer class="bg-white text-dark text-center border-top py-3 mt-5">
        &copy; {{ date('Y') }} Backoffice of My Profile. All rights reserved
    </footer>

    <script src="{{ asset('js/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

<script>
        const API_TOKEN = {{ session("api_token") }};
        console.log(API_TOKEN);
    </script>


    @yield('script')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title', 'web-profile') - {{env('APP_NAME')}}</title>

	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

</head>
<body>
    @include('layouts.partials.navbar')

    <main class="container">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        &copy; {{ date('Y') }} My Profile. All rights reserved
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

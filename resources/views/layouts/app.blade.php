<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title', 'web-profile') - {{env('APP_NAME')}}</title>

	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    	<div class="container">
        	<a href="/" class="navbar-brand">My profile</a>
         <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target='#navbarNav'>
             <span class="navbar-toggler-icon"></span>
         </button>

         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav ms-auto">
               	<li class="nav-item">
                    <a href="/projects" class="nav-link">Projects</a>
                </li>
               	<li class="nav-item">
                    <a href="/about" class="nav-link">About</a>
                </li>
               	<li class="nav-item">
                    <a href="/contact" class="nav-link">Contact</a>
                </li>
             </ul>
         </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        &copy; {{ date('Y') }} My Profile. All rights reserved
    </footer>

    <script src="{{ asset('js/bootsrap.bundle.min.js') }}"></script>
</body>
</html>

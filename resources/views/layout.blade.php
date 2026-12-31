<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Souss Drive | Car rental in Agadir')</title>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&family=Unbounded:wght@500;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<header><a class="logo" href="{{ route('home') }}">souss drive</a><a class="btn" href="{{ route('home') }}#fleet">Choose a car</a></header>
<main>@yield('content')</main>
<footer><b>Souss Drive</b><span>Agadir, Morocco. Fictional company, academic project.</span>
@if (file_exists(public_path('img/credits.txt')))<a href="{{ asset('img/credits.txt') }}">Photo credits</a>@endif</footer>
<script src="{{ asset('js/site.js') }}"></script>
</body></html>

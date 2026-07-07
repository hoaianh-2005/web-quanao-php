<!-- /*
* Bootstrap 5
* Template Name: Furni
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Untree.co">
	<link rel="shortcut icon" href="favicon.png">

	<meta name="description" content="" />
	<meta name="keywords" content="bootstrap, bootstrap4" />

	<!-- Bootstrap CSS -->
	<link href="http://localhost/bt/public/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="http://localhost/bt/public/css/tiny-slider.css" rel="stylesheet">
	<link href="http://localhost/bt/public/css/style.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
	<link rel="stylesheet" href="{{ asset('css/search.css') }}">
	<link href="{{ asset('css/hero-fix.css') }}" rel="stylesheet">
	<link href="{{ asset('css/why-choose-us.css') }}?v={{ time() }}" rel="stylesheet">
	<title>Furni Free Bootstrap 5 Template for Furniture and Interior Design Websites by Untree.co </title>
</head>

<body>

	@include('partials.header')

	@include('partials.banner')

	@yield('noidung')

	@include('partials.footer')
	<script src="http://localhost/bt/public/js/bootstrap.bundle.min.js"></script>
	<script src="http://localhost/bt/public/js/tiny-slider.js"></script>
	<script src="http://localhost/bt/public/js/custom.js"></script>
</body>

</html>
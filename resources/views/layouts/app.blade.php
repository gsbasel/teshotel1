<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HotelKu')</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- bootstrap css -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- style css -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Responsive-->
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <!-- fevicon -->
    <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/gif" />
    <!-- Scrollbar Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/jquery.mCustomScrollbar.min.css') }}">
    <!-- Tweaks for older IEs-->
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
    
    @stack('styles')

    <!-- CSS UTAMA YANG SUDAH DIBERSIHKAN DAN DIGABUNGKAN -->
    <style>
        /* Hero KETO */
        .hero-keto {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/room2.jpg') }}') no-repeat center center/cover;
            display: flex;
            align-items: center;
            color: white;
        }
        .booking-form-keto {
            background: rgba(0,0,0,0.7);
            padding: 40px;
            border-radius: 8px;
            max-width: 400px;
        }
        .booking-form-keto h2 {
            color: white;
            margin-bottom: 25px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .booking-form-keto .form-control {
            border-radius: 0;
            background: transparent;
            border: 1px solid #ccc;
            color: white;
        }
        .booking-form-keto .form-control::placeholder {
            color: #aaa;
        }
        .btn-check-availability {
            background-color: #e91e63;
            border-color: #e91e63;
            color: white;
            padding: 12px 20px;
            font-weight: 600;
            text-transform: uppercase;
            border-radius: 0;
            width: 100%;
            transition: background-color 0.3s;
        }
        .btn-check-availability:hover {
            background-color: #c2185b;
            border-color: #c2185b;
            color: white;
        }

        /* General Styling untuk Semua Halaman */
        .section-padding { padding: 80px 0; }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-size: 2.5rem; font-weight: 700; text-transform: uppercase; position: relative; display: inline-block; padding-bottom: 15px; }
        .section-title h2::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 70px; height: 3px; background-color: #e91e63; }
        
        /* Modern Card Styling */
        .modern-card { border: 1px solid #e0e0e0; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; margin-bottom: 30px; background: #fff; }
        .modern-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .modern-card img { width: 100%; height: 250px; object-fit: cover; }
        .modern-card-body { padding: 25px; }
        .modern-card-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 15px; }
        .modern-card-text { color: #666; margin-bottom: 20px; }
        .btn-modern { background-color: #e91e63; border-color: #e91e63; color: white; padding: 12px 25px; font-weight: 600; text-transform: uppercase; border-radius: 0; transition: background-color 0.3s; }
        .btn-modern:hover { background-color: #c2185b; border-color: #c2185b; color: white; }

        /* Modern Form Styling */
        .form-control-modern { border-radius: 0; border: 1px solid #ccc; padding: 12px; }
        .form-control-modern:focus { border-color: #e91e63; box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25); }

        /* Tombol Admin Login */
        .admin-login-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 60px;
            height: 60px;
            background-color: #343a40;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            z-index: 1000;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .admin-login-btn:hover {
            background-color: #e91e63;
            color: white;
            transform: scale(1.1);
        }
    </style>
</head>
<!-- body -->
<body class="main-layout">
    <!-- loader  -->
    <div class="loader_bg">
        <div class="loader"><img src="{{ asset('images/loading.gif') }}" alt="#"/></div>
    </div>
    <!-- end loader -->
    <!-- header -->
    <header>
        <!-- header inner -->
        <div class="header">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                        <div class="full">
                            <div class="center-desk">
                                <div class="logo">
                                    <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="#"/></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                        <nav class="navigation navbar navbar-expand-md navbar-dark ">
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarsExample04">
                                <ul class="navbar-nav mr-auto">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('about') }}">About</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('rooms.index') }}">Our room</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('gallery') }}">Gallery</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('blog.index') }}">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('contact.create') }}">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- end header -->

    <main>
        @if(session('success'))
            <div class="container alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!--  footer -->
    <footer>
        <div class="footer">
            <div class="container">
                <div class="row">
                    <div class=" col-md-4">
                        <h3>Contact US</h3>
                        <ul class="conta">
                            <li><i class="fa fa-map-marker" aria-hidden="true"></i> Address</li>
                            <li><i class="fa fa-mobile" aria-hidden="true"></i> +01 1234569540</li>
                            <li> <i class="fa fa-envelope" aria-hidden="true"></i><a href="#"> demo@gmail.com</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h3>Menu Link</h3>
                        <ul class="link_menu">
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ route('about') }}"> about</a></li>
                            <li><a href="{{ route('rooms.index') }}">Our Room</a></li>
                            <li><a href="{{ route('gallery') }}">Gallery</a></li>
                            <li><a href="{{ route('blog.index') }}">Blog</a></li>
                            <li><a href="{{ route('contact.create') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h3>News letter</h3>
                        <form class="bottom_form" method="post" action="#">
                            @csrf
                            <input class="enter" placeholder="Enter your email" type="email" name="email" required>
                            <button type="submit" name="subscribe" class="sub_btn">subscribe</button>
                        </form>
                        <ul class="social_icon">
                            <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <div class="container">
                    <div class="row">
                        <div class="col-md-10 offset-md-1">
                            <p>© 2019 All Rights Reserved. Design by <a href="https://html.design/"> Free Html Templates</a><br><br> Distributed by <a href="https://themewagon.com/" target="_blank">ThemeWagon</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- end footer -->

    <!-- Tombol Login Admin -->
    <a href="{{ route('admin.login') }}" class="admin-login-btn" title="Admin Login">
        <i class="fa fa-user-shield"></i>
    </a>

    <!-- Javascript files-->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery-3.0.0.min.js') }}"></script>
    <!-- sidebar -->
    <script src="{{ asset('js/jquery.mCustomScrollbar.concat.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>
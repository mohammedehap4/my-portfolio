<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GhayaTech - معرض الأعمال</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container-header">
            <div class="left-section">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('assets/imag/2.jpg') }}" alt="Ghayatech Logo">
                    </a>
                </div>
            </div>

            <div class="right-section"> 
                <div class="hamburger-menu" id="hamburgerBtn">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>

        <div class="side-nav" id="sideNav">
        <div class="close-menu" id="closeBtn">&times;</div>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">الرئيسية</a></li>
            <li class="has-submenu">
                <a href="#">خدماتنا <i class="fas fa-chevron-down"></i></a>
                <ul class="submenu">
                    @foreach($categories as $category)
                        <li><a href="?category={{ $category->id }}">{{ $category->name_ar }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li><a href="{{ route('home') }}#portfolio">معرض الأعمال</a></li>
            <li><a href="{{ route('categories.page') }}#portfolio"> التصنيفات</a></li>
            <li><a href="{{ url('/contact') }}">اتصل بنا</a></li> 
            <li><a  href="{{ route('login') }}"></i> تسجيل الدخول </a></li>
        </ul>
    </div>
        <div class="overlay" id="navOverlay"></div>
    </header>

    @yield('content')

    <footer class="main-footer">
        <div class="footer-container">
            <p>© 2026 GhayaTech. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
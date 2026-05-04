
<header class="main-header">
    <div class="container-header">
        <div class="right-section">
            <div class="hamburger-menu" id="hamburgerBtn">
                <span></span><span></span><span></span>
            </div>
        </div>

        <div class="center-section">
            <div class="search-wrapper">
                <input type="text" id="searchInput" placeholder="ابحث عن تصميم...">
                <button class="search-btn"><i class="fas fa-search"></i></button>
            </div>
        </div>

        <div class="left-section">
            <div class="logo">
                <img src="{{ asset('assets/imag/2.jpg') }}" alt="Ghayatech Logo">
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
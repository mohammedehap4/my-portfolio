<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض تصاميم غايتك</title>
    {{-- ربط الـ CSS من مجلد assets داخل public --}}
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    @stack('style')
</head>

<body>

    @include('_inc._header')
    @yield('content')




    <footer class="main-footer" style="background: #333; color: white; padding: 40px 0; text-align: center;">
        <div class="footer-container">
            <p>© 2026 GhayaTech. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
    <script>
        // 1. برمجة محرك البحث الأكيدة
        const searchInput = document.getElementById('searchInput');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                let searchText = this.value.toLowerCase();
                let items = document.querySelectorAll('.portfolio-item');

                items.forEach(item => {
                    // قمت بتغيير الجزء أدناه ليبحث عن وسم h4 داخل الكرت
                    let titleElement = item.querySelector('h4');
                    if (titleElement) {
                        let title = titleElement.innerText.toLowerCase();

                        if (title.includes(searchText)) {
                            item.style.display = "block";
                        } else {
                            item.style.display = "none";
                        }
                    }
                });
            });
        }
        // كود إضافي لجعل البحث يقرأ من الرابط (URL)
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const searchKeyword = urlParams.get('search');
            if (searchKeyword) {
                searchInput.value = searchKeyword; // حط الكلمة في مربع البحث
                searchInput.dispatchEvent(new Event('keyup')); // شغل الفلترة فوراً
            }
        }

        // 2. برمجة فتح وإغلاق القائمة الجانبية (Side Nav)
        const sideNav = document.getElementById('sideNav');
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const closeBtn = document.getElementById('closeBtn');

        if (hamburgerBtn && sideNav) {
            hamburgerBtn.onclick = function() {
                sideNav.style.right = "0"; // فتح القائمة
            }
        }

        if (closeBtn) {
            closeBtn.onclick = function() {
                sideNav.style.right = "-300px"; // إغلاق القائمة
            }
        }

        // 3. برمجة القائمة الفرعية (خدماتنا) داخل المنيو
        const submenuToggle = document.querySelector('.has-submenu > a');
        if (submenuToggle) {
            submenuToggle.onclick = function(e) {
                e.preventDefault();
                const submenu = this.nextElementSibling;
                if (submenu.style.display === "block") {
                    submenu.style.display = "none";
                } else {
                    submenu.style.display = "block";
                }
            }
        }
    </script>
    <script src="{{ asset('assets/app.js') }}"></script>
    @stack('script')

</body>

</html>

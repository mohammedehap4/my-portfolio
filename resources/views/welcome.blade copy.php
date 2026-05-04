<!DOCTYPE html>
<html lang="ar" dir="rtl">

@include('_inc._head')

<body>

    @include('_inc._header')

<section class="hero-banner">
    <div class="hero-content">
        <div class="hero-image-container">
            <img src="{{ asset('assets/imag/1.jpg') }}" alt="Creative Design Services">
        </div>
    </div>
</section>

<section class="services-section">
    <h2 class="section-title">خدمات التصميم الإبداعي</h2>

    <div class="services-container">
        @php
            $icons = [
                'UI/UX Design' => 'a1.jpg',
                'تصميم سوشيال ميديا' => 'a2.jpg',
                'تصميم الهوية البصرية' => 'a3.jpg',
                'تصميم للطباعة والنشر' => 'a4.jpg',
            ];
        @endphp

        @foreach($categories as $category)
        <div class="service-card">
            <div class="icon-wrapper">
                <a href="{{ route('home', ['category' => $category->id]) }}#portfolio">
                    <img src="{{ asset('assets/imag/' . ($icons[$category->name_ar] ?? 'a1.jpg')) }}" alt="{{ $category->name_ar }}">
                </a>
            </div>
            <h3>{{ $category->name_ar }}</h3>
        </div>
        @endforeach
    </div>
</section> 


<section id="portfolio" class="portfolio-section" style="padding: 80px 20px; background: #f4f7f6;">
    <h2 class="section-title" style="text-align: center; margin-bottom: 10px;">أعمالنا الإبداعية</h2>
    <p style="text-align: center; color: #777; margin-bottom: 40px;">نحول أفكارك إلى واقع مرئي ملموس</p>
    
    <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; max-width: 1200px; margin: 0 auto;">
        @forelse($designs as $design)
            <div class="portfolio-item" style="background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <div style="position: relative; overflow: hidden; height: 250px;">
                    <img src="{{ asset('storage/' . $design->image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $design->title }}">
                </div>
                <div style="padding: 20px; text-align: right;">
                    <span style="font-size: 12px; color: #007bff; font-weight: bold; text-transform: uppercase;">{{ $design->category->name_ar ?? 'بدون قسم' }}</span>
                    <h4 style="margin: 10px 0; color: #333; font-size: 18px;">{{ $design->title }}</h4>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <p class="text-muted">لا توجد تصاميم مرفوعة حالياً.</p>
            </div>
        @endforelse
    </div>
</section>
</section>

<section class="browse-section">
    <h3 style="text-align: center; color: #004d40; margin-bottom: 40px; font-size: 24px;">تصفح خدمات تصميم</h3>
<div class="browse-grid">
    <div class="browse-column">
        <h4>تصميم سوشيال ميديا</h4>
        <ul>
            {{-- إضافة param البحث (search) لفلترة الصور فوراً --}}
            <li><a href="?category=2&search=مطعم#portfolio">مطاعم</a></li>
            <li><a href="?category=2&search=عطور#portfolio">عطور</a></li>
            <li><a href="?category=2&search=تجميل#portfolio">تجميل</a></li>
            <li><a href="?category=2&search=مجوهرات#portfolio">مجوهرات</a></li>
            <li><a href="?category=2&search=عقار#portfolio">عقارات</a></li>
            <li><a href="?category=2&search=ساعة#portfolio">ساعات</a></li>
            <li><a href="?category=2&search=أثاث#portfolio">أثاث</a></li>
            <li><a href="?category=2&search=عيد#portfolio">اليوم الوطني والمناسبات والأعياد</a></li>
        </ul>
    </div>

    <div class="browse-column">
        <h4>التصميم للطباعة والنشر</h4>
        <ul>
            <li><a href="?category=4&search=لوحة#portfolio">لوحات إعلانية</a></li>
            <li><a href="?category=4&search=بزنس#portfolio">بزنس كارد</a></li>
            <li><a href="?category=4&search=تغليف#portfolio">تغليفات</a></li>
            <li><a href="?category=4&search=بروشور#portfolio">بروشور</a></li>
            <li><a href="?category=4&search=منيو#portfolio">تصميم منيو</a></li>
            <li><a href="?category=4&search=رول#portfolio">رول أب</a></li>
        </ul>
    </div>

    <div class="browse-column">
        <h4>UI/UX Design</h4>
        <ul>
            <li><a href="?category=1&search=تطبيق#portfolio">تصميم تطبيق</a></li>
            <li><a href="?category=1&search=موقع#portfolio">تصميم موقع</a></li>
            <li><a href="?category=1&search=هبوط#portfolio">تصميم صفحة هبوط</a></li>
            <li><a href="?category=1&search=تحكم#portfolio">تصميم لوحة تحكم</a></li>
        </ul>
    </div>

    <div class="browse-column">
        <h4>تصميم الهوية البصرية</h4>
        <ul>
            <li><a href="?category=3&search=لوجو#portfolio">تصميم لوجو</a></li>
        </ul>
    </div>
</div>
</section>

<footer class="main-footer">
...
<footer class="main-footer" style="background: #333; color: white; padding: 40px 0; text-align: center;">
    <div class="footer-container">
        <p>© 2026 GhayaTech. جميع الحقوق محفوظة.</p>
    </div>
</footer>
<script>
    const searchInput = document.getElementById('searchInput');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let searchText = this.value.toLowerCase();
            let items = document.querySelectorAll('.portfolio-item'); 

            items.forEach(item => {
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
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchKeyword = urlParams.get('search');
    if (searchKeyword) {
        searchInput.value = searchKeyword; //
        searchInput.dispatchEvent(new Event('keyup')); // 
    }
}

    const sideNav = document.getElementById('sideNav');
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const closeBtn = document.getElementById('closeBtn');

    if (hamburgerBtn && sideNav) {
        hamburgerBtn.onclick = function() {
            sideNav.style.right = "0"; // 
        }
    }

    if (closeBtn) {
        closeBtn.onclick = function() {
            sideNav.style.right = "-300px"; //  
        }
    }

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
</body>
</html>
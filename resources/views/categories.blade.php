@extends('layouts.main')

@section('content')
    <section class="category-header-section">
        <div class="header-main-content">
            <div class="title-area">
                {{-- تحديث العنوان تلقائياً بناءً على القسم المختار --}}
                <h1>{{ request('category') ? str_replace('-', ' ', request('category')) : 'تصميم منشورات سوشيال ميديا' }}
                </h1>
                <p>حول أفكارك إلى تصاميم مميزة واحترافية</p>
            </div>

            <div class="center-section">
                <div class="search-wrapper">
                    <form action="{{ url('/categories') }}" method="GET" class="search-wrapper">
                        {{-- الحفاظ على القسم المختار أثناء البحث --}}
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="search" placeholder="ابحث عن تصميم..." value="{{ request('search') }}">
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                    </form>
                </div>
            </div>

            <div class="custom-select-wrapper" id="filterBtn" onclick="toggleFilterPop()">
                <span>خدمات مميزة</span>
                <i class="fas fa-chevron-down"></i>
            </div> 

             <div id="filterOverlay" class="filter-pop-overlay">
                <div class="filter-pop-card">
                    <div class="filter-pop-header">
                        <h3>تصفية النتائج</h3>
                        <button class="close-pop-btn" onclick="toggleFilterPop()">&times;</button>
                    </div>

                    <form action="{{ route('categories.page') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif

                        <div class="filter-pop-body">
                            <div class="filter-group">
                                <label>ترتيب حسب</label>
                                <select name="sort" id="sortBy">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label>نطاق السعر</label>
                                <input type="range" name="max_price" min="10" max="1000" id="priceRange" 
                                       value="{{ request('max_price', 1000) }}"
                                       oninput="document.getElementById('rangeValue').innerText = this.value">
                                
                                <div class="range-values">10$ - <span id="rangeValue">{{ request('max_price', 1000) }}</span>$</div>
                            </div>

                            <button type="submit" class="apply-btn">تطبيق التصفية</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="portfolio-layout">
        <div class="container-fluid">
           <aside class="sidebar-categories">
    <h3 class="sidebar-title">الأقسام</h3>

    @foreach ($categories as $mainCategory)
        <div class="category-group">
            {{-- رأس القسم (مثل: تصميم سوشيال ميديا) --}}
            <div class="category-head" onclick="toggleSubMenu(this)" 
                 style="cursor: pointer; display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
                <span style="font-weight: 600;">{{ $mainCategory->name_ar }}</span>
                <i class="fas fa-chevron-down arrow-icon" 
                   style="{{ request('category') == $mainCategory->id ? 'transform: rotate(180deg);' : '' }} transition: 0.3s;"></i>
            </div>
            
            {{-- القائمة الفرعية التي تسحب العناوين من قاعدة بيانات التصاميم --}}
            <ul class="sub-category-list" 
                style="{{ request('category') == $mainCategory->id ? 'display:block;' : 'display:none;' }} list-style: none; padding-right: 20px;">
                
                {{-- رابط عرض الكل --}}
                <li style="padding: 5px 0;">
                    <a href="{{ route('categories.page', ['category' => $mainCategory->id]) }}" 
                       style="text-decoration: none; color: {{ !request('title') && request('category') == $mainCategory->id ? '#1a4d45; font-weight:bold;' : '#666' }};">
                        عرض الكل
                    </a>
                </li>

                {{-- جلب العناوين الفريدة (مثل: مطاعم، تجميل، عطور) المرتبطة بهذا القسم --}}
                @foreach ($mainCategory->designs->pluck('title')->unique() as $designTitle)
                    <li style="padding: 5px 0;">
                        <a href="{{ route('categories.page', ['category' => $mainCategory->id, 'title' => $designTitle]) }}">
    {{ $designTitle }}
</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</aside>

            <main class="gallery-main">
                <div class="gallery-grid" id="designsGrid">
                    @forelse($designs as $index => $design)
                        <div class="work-card {{ $index >= 6 ? 'hidden-item' : '' }}"
                            style="{{ $index >= 6 ? 'display: none;' : '' }}">
                            <img src="{{ asset('storage/' . $design->image) }}" class="clickable-img"
                                alt="{{ $design->title }}">
                        </div>
                    @empty
                        <p style="grid-column: 1/-1; text-align: center; padding: 50px;">
                            لا توجد تصاميم مضافة حالياً في هذا القسم.
                        </p>
                    @endforelse
                </div>

                @if (count($designs) > 6)
                    <div class="load-more-container" id="loadMoreContainer">
                        <button class="btn-load-more" onclick="loadMoreDesigns()">
                            <span>مشاهدة المزيد</span>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                @endif
            </main>
        </div>
    </section>

    {{-- Modal --}}
    <div id="imageModal" class="modal-overlay">
        <div class="modal-container">
            <span class="close-modal" onclick="closeMyModal()">&times;</span>
            <div class="modal-content-wrapper">
                <div class="modal-header">
                    <p class="breadcrumb-text">الرئيسية / التصميم /
                        {{ request('category') ? str_replace('-', ' ', request('category')) : 'الكل' }}</p>
                </div>
                <div class="modal-image-area">
                    <img id="modalFullImage" src="" alt="Full Preview">
                </div>
            </div>
        </div>
    </div>

    <style>
        .sub-category-list li a {
            text-decoration: none;
            color: inherit;
            display: block;
            width: 100%;
        }

        .sub-category-list li.active {
            font-weight: bold;
            color: #1a4d45;
            background: #f0f7f6;
            padding-right: 10px;
            border-radius: 4px;
        }

        .category-group {
            margin-bottom: 10px;
            border-bottom: 1px solid #f5f5f5;
        }

        .sub-category-list {
            list-style: none;
            padding-right: 15px;
            margin-top: 5px;
            overflow: hidden;
        }

        .sub-category-list li {
            padding: 8px 0;
            color: #666;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .sub-category-list li:hover {
            color: #1a4d45;
            padding-right: 5px;
        }
    </style>
@endsection

@push('script')
<script>
    /**
     * وظيفة فتح وإغلاق الأقسام الفرعية
     */
    function toggleSubMenu(element) {
        // تحديد القائمة (ul) التي تلي الـ div مباشرة
        const list = element.nextElementSibling;
        const icon = element.querySelector('.arrow-icon');
        
        // إغلاق أي قوائم أخرى مفتوحة
        document.querySelectorAll('.sub-category-list').forEach(otherList => {
            if (otherList !== list) {
                otherList.style.display = "none";
                const otherIcon = otherList.previousElementSibling.querySelector('.arrow-icon');
                if (otherIcon) otherIcon.style.transform = "rotate(0deg)";
            }
        });

        // تبديل حالة القائمة الحالية
        if (list.style.display === "none" || list.style.display === "") {
            list.style.display = "block";
            if (icon) icon.style.transform = "rotate(180deg)";
        } else {
            list.style.display = "none";
            if (icon) icon.style.transform = "rotate(0deg)";
        }
    }

    /**
     * وظائف الفلتر البوب أب
     */
    function toggleFilterPop() {
        const overlay = document.getElementById('filterOverlay');
        overlay.style.display = (overlay.style.display === 'flex') ? 'none' : 'flex';
    }

    /**
     * وظيفة "تحميل المزيد"
     */
    function loadMoreDesigns() {
        const hiddenItems = document.querySelectorAll('.hidden-item');
        for (let i = 0; i < 6 && i < hiddenItems.length; i++) {
            hiddenItems[i].style.display = 'block';
            hiddenItems[i].style.opacity = '0';
            setTimeout(() => {
                hiddenItems[i].style.transition = 'opacity 0.5s ease';
                hiddenItems[i].style.opacity = '1';
            }, 10);
            hiddenItems[i].classList.remove('hidden-item');
        }
        if (document.querySelectorAll('.hidden-item').length === 0) {
            const container = document.getElementById('loadMoreContainer');
            if (container) container.style.display = 'none';
        }
    }

    /**
     * تكبير الصورة (Modal)
     */
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('clickable-img')) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalFullImage');
            if (modal && modalImg) {
                modal.style.display = 'flex';
                modalImg.src = e.target.src;
                document.body.style.overflow = 'hidden';
            }
        }
    });

    function closeMyModal() {
        const modal = document.getElementById('imageModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    window.onclick = function(event) {
        const modal = document.getElementById('imageModal');
        const filterOverlay = document.getElementById('filterOverlay');
        if (event.target == modal) closeMyModal();
        if (event.target == filterOverlay) toggleFilterPop();
    }
</script>
@endpush
@extends('layouts.main')

@push('style')
    <style>
        .portfolio-item { transition: transform 0.3s ease; cursor: pointer; }
        .portfolio-item:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); }
        
        .service-card { transition: 0.3s; border: 2px solid transparent; }
        .service-card:hover { border-color: #004d40; transform: scale(1.05); }
        .service-card a { text-decoration: none; color: inherit; display: block; padding: 20px; }

        /* تنسيق شريط البحث */
        .search-container {
            max-width: 600px;
            margin: -30px auto 40px;
            position: relative;
            z-index: 10;
        }
        .search-form {
            display: flex;
            background: #fff;
            padding: 10px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .search-input {
            flex: 1;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            outline: none;
            font-size: 16px;
        }
        .search-btn {
            background: #004d40;
            color: #fff;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
        }
        .search-btn:hover { background: #00695c; }

        .filter-reset-btn {
            display: inline-flex;
            align-items: center;
            background-color: #fff;
            color: #004d40;
            border: 2px solid #004d40;
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none !important;
            font-weight: bold;
            transition: 0.3s;
        }
        .filter-reset-btn:hover { background: #004d40; color: #fff; }
    </style>
@endpush

@section('content')
    {{-- قسم الهيرو --}}
    <section class="hero-banner">
        <div class="hero-content">
            <div class="hero-image-container">
                <img src="{{ asset('assets/imag/1.jpg') }}" alt="Creative Design">
            </div>
        </div>
    </section>

    <div class="search-container">
        <form action="{{ url('/') }}#portfolio" method="GET" class="search-form">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            
            <input type="text" name="search" class="search-input" 
                   placeholder="ابحث عن تصميم (عطور، مطاعم...)" 
                   value="{{ request('search') }}">
            
            <button type="submit" class="search-btn">بحث</button>
        </form>
    </div>

    <section class="services-section">
        <h2 class="section-title">خدمات التصميم الإبداعي</h2>
        <div class="services-container">
            @foreach ($categories as $category)
                <div class="service-card {{ request('category') == $category->id ? 'active-filter' : '' }}">
                    <a href="{{ route('home', ['category' => $category->id, 'search' => request('search')]) }}#portfolio">
                        <div class="icon-wrapper">
                            <img src="{{ asset('assets/imag/' . ($category->image ?? 'a1.jpg')) }}" alt="{{ $category->name_ar }}">
                        </div>
                        <h3>{{ $category->name_ar }}</h3>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- قسم معرض الأعمال --}}
    <section id="portfolio" class="portfolio-section" style="padding: 80px 20px; background: #f4f7f6;">
        <h2 class="section-title" style="text-align: center; margin-bottom: 10px;">أعمالنا الإبداعية</h2>
        
        @if(request('category') || request('search'))
            <div style="text-align: center; margin-bottom: 30px;">
                <p class="mb-2">
                    نتائج البحث عن: <strong>{{ request('search') ?: (isset($selectedCategory) ? $selectedCategory->name_ar : 'كل التصاميم') }}</strong>
                </p>
                <a href="{{ route('home') }}#portfolio" class="filter-reset-btn">
                    إلغاء الفلترة وعرض الكل
                </a>
            </div>
        @endif

        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; max-width: 1200px; margin: 0 auto;">
            @forelse($designs as $design)
                <div class="portfolio-item" style="background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <div style="position: relative; overflow: hidden; height: 250px;">
                        <img src="{{ asset('storage/' . $design->image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $design->title }}">
                    </div>
                    <div style="padding: 20px; text-align: right;">
                        <span style="font-size: 12px; color: #007bff; font-weight: bold;">
                            {{ $design->category->name_ar ?? 'عام' }}
                        </span>
                        <h4 style="margin: 10px 0; color: #333; font-size: 18px;">{{ $design->title }}</h4>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p class="text-muted">لا توجد نتائج مطابقة لـ "{{ request('search') }}" حالياً.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
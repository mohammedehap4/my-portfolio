<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>لوحة التحكم | مرتبة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #343a40; color: white; padding-top: 20px; right: 0; }
        .main-content { margin-right: 250px; padding: 30px; }
        .nav-link { color: #c2c7d0; margin-bottom: 10px; }
        .nav-link.active { background: #007bff; color: white; border-radius: 5px; } 
        
    </style>
</head>
<body>
    <div class="sidebar">
    <h4 class="text-center mb-4">Design Hub</h4>
    <nav class="nav flex-column px-3">
        <a class="nav-link" href="{{ route('designs.index') }}"><i class="fas fa-list ml-2"></i> كل التصاميم</a>
        <a class="nav-link active" href="{{ route('designs.create') }}"><i class="fas fa-plus ml-2"></i> إضافة تصميم</a>
        <a class="nav-link active" href="{{ route('login') }}"><i class="fas fa-sign-in-alt ml-2"></i> login </a>
        <a class="nav-link active" href="{{ route('home') }}"><i class="fas fa-eye ml-2"></i> معاينة الموقع</a>
        <a class="nav-link active" href="{{ route('designs.index') }}"><i class="fas fa-tasks ml-2"></i> ادارة التصاميم</a>
        <a class="nav-link active" href="{{ route('categories.page') }}"><i class="fas fa-tags ml-2"></i> التصنيفات</a> 
                <a class="nav-link active" href="{{ route('categories.index') }}"><i class="fas fa-tags ml-2"></i> ادارة الاقسام</a> 

        <a class="nav-link active" href="{{ route('messages.index') }}"><i class="fas fa-envelope ml-2"></i> عرض الرسائل 
            <span class="badge bg-danger">{{ \App\Models\Contact::count() }}</span> 
        </a>

        <hr class="text-white-50 my-3">
        <p class="text-white-50 px-3 small" style="letter-spacing: 1px;">تصفح حسب القسم</p>
        
        @php
            $allCategories = \App\Models\Category::all();
        @endphp

        @foreach($allCategories as $cat)
            <a class="nav-link" 
               href="{{ route('home', ['category' => $cat->id]) }}#portfolio" 
               style="font-size: 0.85rem; padding: 8px 20px; transition: 0.3s;">
                <i class="fas fa-chevron-left ml-2" style="font-size: 10px;"></i> {{ $cat->name_ar }}
            </a>
        @endforeach

    </nav>
</div>

    <div class="main-content">
        @yield('content')
    </div>
</body>
</html>
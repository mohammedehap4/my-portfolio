@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid text-right" dir="rtl">
        <div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">إدارة الأعمال والتصاميم</h1>
    </div>
    <div class="col-sm-6 text-left">
        <a href="{{ route('designs.create') }}" class="btn btn-primary shadow ml-2">
            <i class="fas fa-plus-circle ml-1"></i> إضافة عمل جديد
        </a>
        
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-outline-danger shadow-sm">
                <i class="fas fa-sign-out-alt"></i> خروج
            </button>
        </form>
    </div>
</div>

        {{-- رسالة النجاح عند الحذف أو الإضافة --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-right">
                <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <div class="row">
            @forelse($designs as $design)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <img src="{{ asset('storage/' . $design->image) }}" 
                                 class="card-img-top" 
                                 style="object-fit: cover; height: 100%; width: 100%;"
                                 alt="{{ $design->title }}">
                            <span class="badge badge-info" style="position: absolute; top: 10px; right: 10px; padding: 8px 12px; font-weight: normal;">
                                {{ $design->category->name_ar }}
                            </span>
                        </div>
                        
                        <div class="card-body text-center">
                            <h5 class="card-title font-weight-bold mb-3 w-100">{{ $design->title }}</h5>
                            <div class="d-flex justify-content-center pt-2 border-top">
                                
                                {{-- 1. تعديل رابط التعديل --}}
                                <a href="{{ route('designs.edit', $design->id) }}" class="btn btn-sm btn-outline-primary mx-1">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>

                                {{-- 2. تعديل فورم الحذف --}}
                                <form action="{{ route('designs.destroy', $design->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا التصميم نهائياً؟')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger mx-1">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white shadow-sm" style="border-radius: 15px;">
                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد تصاميم مرفوعة حالياً. ابدأ بإضافة عملك الأول!</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
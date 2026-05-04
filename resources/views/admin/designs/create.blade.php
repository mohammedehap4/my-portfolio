@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-primary">إضافة تصميم جديد</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('designs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3 text-end">
                    <label class="form-label">عنوان التصميم</label>
                    <input type="text" name="title" class="form-control" placeholder="أدخل العنوان" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3 text-end">
                    <label class="form-label">القسم</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">اختر القسم...</option>
                        @forelse($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name_ar }}</option>
                        @empty
                            <option value="" disabled>لا توجد أقسام مضافة في قاعدة البيانات</option>
                        @endforelse
                    </select>
                    <small class="text-muted">إذا لم تجد أقساماً، تأكد من إضافتها أولاً من لوحة تحكم الأقسام.</small>
                </div>

                <div class="mb-3 text-end">
                    <label class="form-label">صورة التصميم</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="mb-3 text-end">
                    <label class="form-label">الوصف (اختياري)</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">حفظ التصميم</button>
            </form>
        </div>
    </div>
</div>
@endsection
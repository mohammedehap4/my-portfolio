@extends('layouts.admin')

@section('content')
<div class="container-fluid text-right" dir="rtl">
    <div class="card card-primary shadow">
        <div class="card-header">
            <h3 class="card-title float-right">تعديل التصميم: {{ $design->title }}</h3>
        </div>
        <form action="{{ route('designs.update', $design->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="form-group">
                    <label>عنوان التصميم</label>
                    <input type="text" name="title" class="form-control" value="{{ $design->title }}" required>
                </div>
                <div class="form-group">
                    <label>القسم</label>
                    <select name="category_id" class="form-control">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $design->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>الصورة الحالية</label><br>
                    <img src="{{ asset('storage/' . $design->image) }}" width="150" class="img-thumbnail mb-2">
                    <br>
                    <label>تغيير الصورة (اختياري)</label>
                    <input type="file" name="image" class="form-control">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success px-5">تحديث البيانات</button>
                <a href="{{ route('designs.index') }}" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
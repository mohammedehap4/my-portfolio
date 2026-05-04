@extends('layouts.admin') {{-- أو استخدم الـ Header والـ Footer مباشرة --}}

@section('content')
<section class="contact-section" style="padding: 100px 20px; background: #fdfdfd;">
    <div class="container" style="max-width: 900px; margin: 0 auto; direction: rtl; text-align: right;">
        <h2 style="color: #004d40; margin-bottom: 10px; font-size: 32px;">تواصل معنا</h2>
        <p style="color: #666; margin-bottom: 40px;">لديك مشروع إبداعي؟ نحن هنا لنحوله إلى واقع.</p>

        @if(session('success'))
    <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif
              @if(session('success'))
    
@endif


@error('name')
    <span style="color: red; font-size: 12px;">{{ $message }}</span>
@enderror
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            <form action="{{ route('contact.send') }}" method="POST" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">الاسم الكامل</label>
                    <input type="text" name="name" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" required> 
                    
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">البريد الإلكتروني</label>
                    <input type="email" name="email" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" required>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">نوع الخدمة المطلوبة</label>
                    <select name="service" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                        @foreach($categories as $category)
                            <option value="{{ $category->name_ar }}">{{ $category->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">تفاصيل مشروعك</label>
                    <textarea name="message" rows="5" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;" required></textarea>
                </div>
                <button type="submit" style="background: #004d40; color: #fff; padding: 15px 40px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%;">إرسال الرسالة</button>
            </form>

            <div style="padding: 20px;">
                <h4 style="color: #004d40; margin-bottom: 20px;">معلومات التواصل</h4>
                <p style="margin-bottom: 15px;"><i class="fas fa-envelope" style="margin-left: 10px; color: #004d40;"></i> info@ghayatech.com</p>
                <p style="margin-bottom: 15px;"><i class="fas fa-phone" style="margin-left: 10px; color: #004d40;"></i> +972 59XX XXX XX</p>
                <p style="margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="margin-left: 10px; color: #004d40;"></i>  فـلسطين</p>
                <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
                <h4 style="color: #004d40; margin-bottom: 20px;">تابعنا على</h4>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="color: #004d40; font-size: 24px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: #004d40; font-size: 24px;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: #004d40; font-size: 24px;"><i class="fab fa-behance"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
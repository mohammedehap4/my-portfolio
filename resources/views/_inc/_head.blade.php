<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض تصاميم غايتك</title>
    {{-- ربط الـ CSS من مجلد assets داخل public --}}
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .portfolio-item { transition: transform 0.3s ease; cursor: pointer; }
        .portfolio-item:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); } 
        /* التنسيق الجديد لقسم التصفح */
    /* التنسيق الجديد بدون خطوط فاصلة */
    .browse-section {
        padding: 60px 20px;
        background: #fff;
        border-top: 1px solid #eee;
    }
    
    .browse-grid {
        display: flex; 
        justify-content: center;
        max-width: 1200px;
        margin: 0 auto;
        direction: rtl;
    }

    .browse-column {
        flex: 1;
        padding: 0 25px;
        /* قمنا بحذف border-left من هنا */
        text-align: right;
    }

    .browse-column h4 {
        color: #004d40;
        margin-bottom: 20px;
        font-size: 18px;
        font-weight: bold;
        position: relative;
    }

    /* إضافة خط صغير تحت العنوان فقط لتمييزه */
    .browse-column h4::after {
        content: '';
        display: block;
        width: 30px;
        height: 2px;
        background: #004d40;
        margin-top: 5px;
    }

    .browse-column ul {
        list-style: none;
        padding: 0;
    }

    .browse-column ul li {
        margin-bottom: 12px;
    }

    .browse-column ul li a {
        text-decoration: none;
        color: #555;
        font-size: 14px;
        transition: 0.3s;
        display: block;
    }

    .browse-column ul li a:hover {
        color: #004d40;
        padding-right: 5px; /* حركة لليمين بسيطة عند التأشير بدلاً من التزييح */
    }

    @media (max-width: 768px) {
        .browse-grid { flex-direction: column; }
        .browse-column { padding: 20px 0; text-align: center; }
        .browse-column h4::after { margin: 5px auto; } /* تمليط الخط الصغير في الموبايل */
    }
    </style>
    @style('style')
</head>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة رسائل التواصل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">وارد رسائل التواصل</h2>
            <span class="badge bg-secondary">إجمالي الرسائل: {{ $messages->count() }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>الاسم</th>
                            <th>الإيميل</th>
                            <th>الخدمة</th>
                            <th>الرسالة</th>
                            <th>التاريخ</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                        <tr>
                            <td class="fw-bold">{{ $msg->name }}</td>
                            <td>{{ $msg->email }}</td>
                            <td><span class="badge bg-info text-dark">{{ $msg->service }}</span></td>
                            <td style="max-width: 250px;">{{ $msg->message }}</td>
                            <td>{{ $msg->created_at->format('Y-m-d') }}</td>
                            <td class="text-center">
                                <form action="{{ route('messages.destroy', $msg->id) }}" method="POST" 
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة نهائياً؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">لا توجد رسائل حالياً.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
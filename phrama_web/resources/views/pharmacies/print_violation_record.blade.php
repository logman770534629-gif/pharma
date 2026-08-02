<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل مخالفات صيدلية - {{ $pharmacy->name }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #fff;
            color: #000;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .info-box {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000 !important;
            padding: 8px;
            text-align: right;
            vertical-align: top;
        }

        table th {
            background-color: #eee !important;
            -webkit-print-color-adjust: exact;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 50px;
            font-size: 12px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
                margin: 0;
            }

            table th {
                background-color: #eee !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="text-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ طباعة أو حفظ كـ PDF
        </button>
    </div>

    <div class="header">
        <h2>نظام إدارة الصيدليات</h2>
        <h4>سجل مخالفات</h4>
        <p class="mb-0">تاريخ السجل: {{ now()->format('Y-m-d') }}</p>
    </div>

    <div class="info-box">
        <div class="row">
            <div class="col-sm-6">
                <strong>اسم الصيدلية:</strong> {{ $pharmacy->name }}<br>
                <strong>المالك:</strong> {{ $pharmacy->owner_name }} ({{ $pharmacy->owner_qualification }})<br>
                <strong>العنوان:</strong> {{ $pharmacy->district->name ?? 'غير محدد' }} - {{ $pharmacy->address }}
            </div>
            <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                <strong>رقم الترخيص:</strong> {{ $pharmacy->license_number ?? 'لا يوجد' }}<br>
                <strong>حالة الترخيص:</strong> {{ $pharmacy->license_status_label ?? $pharmacy->license_status }}<br>
                <strong>تاريخ الإصدار:</strong> {{ $pharmacy->issue_date ?? 'غير محدد' }}
            </div>
        </div>
    </div>

    <h5 class="mb-3">قائمة المخالفات المسجلة:</h5>

    @if($pharmacy->violations->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="5%">م</th>
                <th width="15%">التاريخ</th>
                <th width="25%">نوع المخالفة والتفاصيل</th>
                <th width="10%">الخطورة</th>
                <th width="10%">الحالة</th>
                <th width="15%">المسجل</th>
                <th width="20%">ملاحظات وإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pharmacy->violations as $violation)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td dir="ltr" class="text-center">{{ $violation->created_at->format('Y-m-d') }}<br><small>{{
                        $violation->created_at->format('H:i') }}</small></td>
                <td>
                    <strong>{{ $violation->type->name ?? 'غير محدد' }}</strong>
                    @if($violation->description)
                    <div class="mt-1" style="font-size: 13px;">{{ $violation->description }}</div>
                    @endif
                </td>
                <td class="text-center">
                    @if($violation->severity == 'high') عالية
                    @elseif($violation->severity == 'medium') متوسطة
                    @else منخفضة @endif
                </td>
                <td class="text-center">
                    @if($violation->status == 'pending') قيد الانتظار
                    @elseif($violation->status == 'in_progress') جاري التنفيذ
                    @elseif($violation->status == 'done') مكتملة
                    @elseif($violation->status == 'cancelled') ملغاة
                    @endif
                </td>
                <td>{{ $violation->user->name ?? 'مجهول' }}</td>
                <td style="font-size: 13px;">
                    @if($violation->action_taken)
                    <strong>الإجراء:</strong> {{ $violation->action_taken }}<br>
                    @endif
                    @if($violation->status == 'cancelled' && $violation->cancellation_reason)
                    <strong>إلغاء:</strong> {{ $violation->cancellation_reason }} (بواسطة: {{
                    $violation->cancelledByUser->name ?? 'مجهول' }})
                    @endif
                    @if(!$violation->action_taken && !($violation->status == 'cancelled' &&
                    $violation->cancellation_reason))
                    -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="alert alert-secondary text-center" style="border: 1px solid #000; color: #000; background-color: #fff;">
        لا توجد أي مخالفات مسجلة في سجل هذه الصيدلية حتى تاريخه.
    </div>
    @endif

    <div class="footer">
        <p>تم استخراج هذا السجل الآلي من نظام إدارة الصيدليات.</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>

    <!-- إضافة سكربت الطباعة التلقائية -->
    <script>
        window.onload = function  () {
            // ننتظر قليلاً حتى يكتمل تحميل الصفحة والخطوط
            setTimeout(functio n () {
                window.print();
            }, 500);
        };
    </script>
</body>

</html>

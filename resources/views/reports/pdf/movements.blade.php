<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تقرير حركات المخزون</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            color: #333;
            font-size: 18px;
            margin: 0 0 5px 0;
        }
        .header .date {
            color: #666;
            font-size: 10px;
        }
        .company-info {
            text-align: center;
            margin-bottom: 20px;
            font-size: 10px;
            color: #555;
        }
        .filter-info {
            margin-bottom: 15px;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 4px;
            font-size: 9px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }
        th {
            background-color: #333;
            color: white;
            padding: 8px 5px;
            text-align: center;
            font-weight: bold;
        }
        td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .total-row {
            font-weight: bold;
            background-color: #e9ecef;
        }
        .badge-in {
            color: #28a745;
            font-weight: bold;
        }
        .badge-out {
            color: #dc3545;
            font-weight: bold;
        }
        .text-right {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير حركات المخزون</h1>
        <div class="date">تم الإنشاء في {{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="company-info">
        <strong>نظام إدارة المخزون</strong>
    </div>

    <div class="filter-info">
        <strong>الفترة:</strong>
        @if(request('date_from') || request('date_to'))
            من {{ request('date_from') ? date('d/m/Y', strtotime(request('date_from'))) : 'البداية' }}
            إلى {{ request('date_to') ? date('d/m/Y', strtotime(request('date_to'))) : now()->format('d/m/Y') }}
        @else
            جميع الحركات
        @endif

        @if(request('product_id') && isset($movements[0]))
            <br><strong>المنتج:</strong> {{ $movements[0]->product->designation }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>الوثيقة</th>
                <th>المنتج</th>
                <th>النوع</th>
                <th>الكمية</th>
                <th>الجهة</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements ?? [] as $movement)
            <tr>
                <td>{{ $movement->movement_date->format('d/m/Y') }}</td>
                <td>{{ $movement->document_ref }}</td>
                <td>{{ $movement->product->designation }}</td>
                <td class="{{ $movement->type == 'IN' ? 'badge-in' : 'badge-out' }}">
                    {{ $movement->type == 'IN' ? 'وارد' : 'صادر' }}
                </td>
                <td>{{ number_format($movement->quantity) }} {{ $movement->product->unit }}</td>
                <td>{{ $movement->supplier ?? $movement->customer ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right"><strong>المجموع:</strong></td>
                <td><strong>{{ number_format($movements->sum('quantity')) }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>تم إنشاء هذا التقرير تلقائياً - {{ now()->format('d/m/Y H:i:s') }} - عدد الحركات: {{ $movements->count() }}</p>
    </div>
</body>
</html>

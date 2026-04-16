<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="utf-8">
    <title>تقرير المخزون</title>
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
        .summary {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: center;
        }
        .summary span {
            margin: 0 10px;
            display: inline-block;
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
        .low-stock {
            background-color: #fff3cd;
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
        .text-danger {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير حالة المخزون</h1>
        <div class="date">تم الإنشاء في {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <div class="company-info">
        <strong>نظام إدارة المخزون</strong>
    </div>

    <div class="summary">
        <span>📦 إجمالي المنتجات: <strong>{{ number_format($products->count() ?? 0) }}</strong></span>
        <span>⚠️ مخزون منخفض: <strong>{{ number_format($products->filter->is_low_stock->count() ?? 0) }}</strong></span>
        <span>📊 إجمالي الوحدات: <strong>{{ number_format($products->sum('current_stock') ?? 0) }}</strong></span>
    </div>

    <table>
        <thead>
            <tr>
                <th>الرمز</th>
                <th>اسم المنتج</th>
                <th>الفئة</th>
                <th>الوحدة</th>
                <th>المخزون الحالي</th>
                <th>الحد الأدنى</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products ?? [] as $product)
            <tr class="{{ $product->is_low_stock ? 'low-stock' : '' }}">
                <td>{{ $product->sku }}</td>
                <td>{{ $product->designation }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->unit }}</td>
                <td class="{{ $product->is_low_stock ? 'text-danger' : '' }}">
                    {{ number_format($product->current_stock) }}
                </td>
                <td>{{ number_format($product->min_stock) }}</td>
                <td>
                    @if($product->is_low_stock)
                        مخزون منخفض
                    @else
                        متوفر
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4"><strong>الإجمالي:</strong></td>
                <td><strong>{{ number_format($products->sum('current_stock') ?? 0) }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>تم إنشاء هذا التقرير تلقائياً - {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>

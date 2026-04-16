<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بطاقة المخزون اليومية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .sheet-container {
            max-width: 1400px;
            margin: 0 auto;
            background-color: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            border-radius: 10px;
        }

        .header-ar {
            font-size: 24px;
            font-weight: 700;
            color: #1e3c72;
            text-align: center;
            margin-bottom: 5px;
        }

        .header-fr {
            font-size: 18px;
            color: #2a5298;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
        }

        .date-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }

        .date-ar {
            font-size: 22px;
            font-weight: 700;
        }

        .date-fr {
            font-size: 16px;
            opacity: 0.9;
        }

        .section-title {
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 20px 0 15px;
            font-weight: 700;
            color: #495057;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-ar {
            width: 100%;
            border-collapse: collapse;
        }

        .table-ar th {
            background-color: #1e3c72;
            color: white;
            font-weight: 500;
            text-align: center;
            padding: 12px;
            font-size: 14px;
        }

        .table-ar td {
            padding: 10px;
            border: 1px solid #dee2e6;
            text-align: center;
            vertical-align: middle;
        }

        .table-ar tbody tr:hover {
            background-color: #f8f9fa;
        }

        .supplier-badge {
            background-color: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }

        .service-badge {
            background-color: #17a2b8;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }

        .total-row {
            background-color: #e9ecef;
            font-weight: 700;
        }

        .signature-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px dashed #dee2e6;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 40px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        .btn-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s;
            z-index: 1000;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        @media print {
            .btn-print {
                display: none;
            }
            body {
                background-color: white;
                padding: 0;
            }
            .sheet-container {
                box-shadow: none;
                padding: 10px;
            }
        }

        .stats-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="sheet-container" id="printArea">
        <!-- Header -->
        <div class="header-ar">
            <i class="bi bi-journal-text"></i> بطاقة المخزون اليومية
        </div>
        <div class="header-fr">
            FICHE DE STOCK JOURNALIÈRE
        </div>

        <!-- Date -->
        <div class="date-box">
            <div class="date-ar">
                {{ $date->format('Y/m/d') }} هـ - {{ $date->format('d F Y') }} م
            </div>
            <div class="date-fr">
                {{ $date->format('l d F Y') }}
            </div>
        </div>

        <!-- Statistics Cards (sans prix) -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <i class="bi bi-box-seam fs-2"></i>
                    <h5>إجمالي الواردات</h5>
                    <h3>{{ $totalEntries }}</h3>
                    <small>Total Entrées</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #5f2c82 0%, #49a09d 100%);">
                    <i class="bi bi-truck fs-2"></i>
                    <h5>إجمالي الصادرات</h5>
                    <h3>{{ $totalExits }}</h3>
                    <small>Total Sorties</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <i class="bi bi-people fs-2"></i>
                    <h5>الموردين</h5>
                    <h3>{{ $suppliersCount }}</h3>
                    <small>Fournisseurs</small>
                </div>
            </div>
        </div>

        <!-- Entrées (واردات) - Sans prix -->
        <div class="section-title">
            <span><i class="bi bi-arrow-down-circle"></i> الواردات - ENTRÉES</span>
            <span class="badge bg-success">Total: {{ $entries->sum('quantity') }}</span>
        </div>

        <table class="table-ar table-bordered mb-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج<br>Article</th>
                    <th>التاريخ<br>Date</th>
                    <th>رقم الوثيقة<br>N° Document</th>
                    <th>الكمية<br>Quantité</th>
                    <th>المورد<br>Fournisseur</th>
                    <th>ملاحظات<br>Observations</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $index => $entry)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $entry->product->designation ?? 'N/A' }}</td>
                    <td>{{ $entry->movement_date->format('d/m/Y') }}</td>
                    <td>{{ $entry->document_ref }}</td>
                    <td><span class="fw-bold">{{ $entry->quantity }}</span> {{ $entry->product->unit ?? '' }}</td>
                    <td>
                        <span class="supplier-badge">
                            {{ $entry->supplier->name ?? $entry->supplier_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>{{ $entry->remarks ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد واردات اليوم</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Sorties (صادرات) - Sans prix -->
        <div class="section-title">
            <span><i class="bi bi-arrow-up-circle"></i> الصادرات - SORTIES</span>
            <span class="badge bg-danger">Total: {{ $exits->sum('quantity') }}</span>
        </div>

        <table class="table-ar table-bordered mb-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج<br>Article</th>
                    <th>التاريخ<br>Date</th>
                    <th>رقم الوثيقة<br>N° Document</th>
                    <th>الكمية<br>Quantité</th>
                    <th>الجهة المستفيدة<br>Destination</th>
                    <th>ملاحظات<br>Observations</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exits as $index => $exit)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $exit->product->designation ?? 'N/A' }}</td>
                    <td>{{ $exit->movement_date->format('d/m/Y') }}</td>
                    <td>{{ $exit->document_ref }}</td>
                    <td><span class="fw-bold">{{ $exit->quantity }}</span> {{ $exit->product->unit ?? '' }}</td>
                    <td>{{ $exit->customer ?? $exit->service_destination ?? 'N/A' }}</td>
                    <td>{{ $exit->remarks ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد صادرات اليوم</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Services (الخدمات) -->
        <div class="section-title">
            <span><i class="bi bi-gear"></i> الخدمات - SERVICES</span>
            <span class="badge bg-info">Total: {{ $services->count() }}</span>
        </div>

        <table class="table-ar table-bordered mb-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الخدمة<br>Service</th>
                    <th>النوع<br>Type</th>
                    <th>الوجهة<br>Destination</th>
                    <th>الكمية<br>Quantité</th>
                    <th>طالب الخدمة<br>Requérant</th>
                    <th>ملاحظات<br>Observations</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $index => $service)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $service->service_name }}</td>
                    <td><span class="badge bg-secondary">{{ $service->service_type ?? '-' }}</span></td>
                    <td>{{ $service->service_destination }}</td>
                    <td>{{ $service->quantity }} {{ $service->product->unit ?? '' }}</td>
                    <td>{{ $service->requester_name ?? $service->customer ?? 'N/A' }}</td>
                    <td>{{ $service->remarks ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">لا توجد خدمات اليوم</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Résumé et signatures -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">ملخص اليوم</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr><th>إجمالي الواردات:</th><td>{{ $entries->sum('quantity') }}</td></tr>
                            <tr><th>إجمالي الصادرات:</th><td>{{ $exits->sum('quantity') }}</td></tr>
                            <tr><th>عدد الخدمات:</th><td>{{ $services->count() }}</td></tr>
                            <tr><th>عدد الموردين:</th><td>{{ $suppliersCount }}</td></tr>
                            <tr><th>المخزون النهائي:</th><td><strong>{{ $finalStock }}</strong></td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">التوقيعات</h5>
                    </div>
                    <div class="card-body">
                        <div class="signature-section">
                            <div class="signature-box">
                                <div>المسؤول</div>
                                <div class="signature-line">التوقيع</div>
                            </div>
                            <div class="signature-box">
                                <div>أمين المخزن</div>
                                <div class="signature-line">التوقيع</div>
                            </div>
                            <div class="signature-box">
                                <div>المدقق</div>
                                <div class="signature-line">التوقيع</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">
        <i class="bi bi-printer"></i> طباعة
    </button>
</body>
</html>

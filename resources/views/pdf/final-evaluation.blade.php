<?php
/**
 * Official Tadarab Final Evaluation PDF.
 *
 * Uses a separate document identity from the in-app Filament brand
 * (Cairo 900 / 300, #3A645B / #666666). Rendered with Browsershot so Arabic
 * glyphs and CSS grid layout are honored; dompdf supports neither.
 */
$isArabic = app()->getLocale() === 'ar';
$documentRef = 'TDRB-' . now()->format('Y') . '-' . str_pad((string) $evaluation->id, 5, '0', STR_PAD_LEFT);
$criteriaLabels = $isArabic
    ? [
        'enthusiasm' => 'الحماس',
        'work_quality' => 'جودة العمل',
        'initiative' => 'المبادرة',
        'dependability' => 'الاعتمادية',
        'learning_ability' => 'القدرة على التعلم',
        'judgment' => 'الحكم على الأمور',
        'relations' => 'العلاقات مع الزملاء',
        'attendance' => 'الحضور',
        'punctuality' => 'الالتزام بالمواعيد',
    ]
    : [
        'enthusiasm' => 'Enthusiasm',
        'work_quality' => 'Work Quality',
        'initiative' => 'Initiative',
        'dependability' => 'Dependability',
        'learning_ability' => 'Learning Ability',
        'judgment' => 'Judgment',
        'relations' => 'Relations with Colleagues',
        'attendance' => 'Attendance',
        'punctuality' => 'Punctuality',
    ];
$scoreLabels = $isArabic
    ? [1 => 'ضعيف', 2 => 'مقبول', 3 => 'جيد', 4 => 'ممتاز']
    : [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Excellent'];
?>
<!DOCTYPE html>
<html lang="{{ $isArabic ? 'ar' : 'en' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $documentRef }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4;
            margin: 14mm 16mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Cairo', sans-serif;
            font-weight: 300; /* Cairo Light */
            color: #666666;
            font-size: 12pt;
        }

        .doc-control {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dcdcdc;
            padding-bottom: 8px;
            margin-bottom: 22px;
            font-size: 9pt;
            color: #666666;
            font-weight: 300;
        }

        .doc-control strong {
            font-weight: 700;
            color: #3A645B;
        }

        .main-title {
            font-family: 'Cairo', sans-serif;
            font-weight: 900; /* Cairo Black */
            color: #3A645B;
            font-size: 32pt; /* Scaled from 48pt to fit the A4 header */
            line-height: 1.15;
            margin: 0 0 4px 0;
        }

        .main-subtitle {
            font-weight: 300; /* Cairo Light */
            color: #666666;
            font-size: 12pt;
            margin: 0 0 26px 0;
        }

        .header {
            font-family: 'Cairo', sans-serif;
            font-weight: 900; /* Cairo Black */
            color: #3A645B;
            font-size: 16pt;
            margin: 0 0 12px 0;
            padding-bottom: 6px;
            border-bottom: 2px solid #3A645B;
        }

        section {
            margin-bottom: 26px;
        }

        .participants-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .participant-card {
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            padding: 14px 16px;
        }

        .participant-card .label {
            font-size: 9pt;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #3A645B;
            margin-bottom: 2px;
        }

        .participant-card .value {
            font-size: 12pt;
            font-weight: 400;
            color: #333333;
            margin-bottom: 10px;
        }

        .criteria-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .criterion {
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .criterion .criterion-name {
            font-size: 11pt;
            font-weight: 400;
            color: #333333;
        }

        .criterion .criterion-score {
            display: inline-block;
            font-size: 9pt;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            color: #ffffff;
            white-space: nowrap;
        }

        .score-1 { background-color: #b3403a; }
        .score-2 { background-color: #c49a6c; }
        .score-3 { background-color: #148676; }
        .score-4 { background-color: #3A645B; }

        .comments-box {
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 12pt;
            font-weight: 300;
            color: #666666;
            min-height: 60px;
            white-space: pre-wrap;
        }

        .totals {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .total-card {
            border-radius: 8px;
            background-color: #3A645B;
            color: #ffffff;
            padding: 18px 20px;
            text-align: center;
        }

        .total-card .total-value {
            font-family: 'Cairo', sans-serif;
            font-weight: 900;
            font-size: 30pt;
            line-height: 1;
        }

        .total-card .total-label {
            font-size: 10pt;
            font-weight: 300;
            margin-top: 4px;
            letter-spacing: 0.03em;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 34px;
        }

        .signature-line {
            border-top: 1px solid #999999;
            padding-top: 6px;
            font-size: 10pt;
            color: #666666;
        }

        .signature-line .name {
            font-weight: 600;
            color: #333333;
            font-size: 11pt;
        }

        footer.page-footer {
            margin-top: 30px;
            border-top: 1px solid #dcdcdc;
            padding-top: 8px;
            font-size: 8pt;
            color: #999999;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <div class="doc-control">
        <span>{{ $isArabic ? 'مرجع الوثيقة' : 'Document Reference' }}: <strong>{{ $documentRef }}</strong></span>
        <span>{{ $isArabic ? 'تاريخ الإصدار' : 'Issued' }}: {{ now()->format('Y-m-d') }}</span>
    </div>

    <h1 class="main-title">{{ $isArabic ? 'التقييم النهائي للمتدرب' : 'Final Trainee Evaluation' }}</h1>
    <p class="main-subtitle">
        {{ $isArabic
            ? 'وثيقة رسمية - برنامج التدريب التعاوني - إدارة تقنية المعلومات'
            : 'Official Document - IT Department Cooperative Training Program' }}
    </p>

    <section>
        <h2 class="header">{{ $isArabic ? 'بيانات المتدرب والمشرف' : 'Trainee & Supervisor Information' }}</h2>
        <div class="participants-grid">
            <div class="participant-card">
                <div class="label">{{ $isArabic ? 'اسم المتدرب' : 'Trainee Name' }}</div>
                <div class="value">{{ $evaluation->trainee?->name ?? '-' }}</div>

                <div class="label">{{ $isArabic ? 'البريد الإلكتروني' : 'Email' }}</div>
                <div class="value">{{ $evaluation->trainee?->email ?? '-' }}</div>
            </div>

            <div class="participant-card">
                <div class="label">{{ $isArabic ? 'اسم المشرف' : 'Supervisor Name' }}</div>
                <div class="value">{{ $evaluation->supervisor?->name ?? '-' }}</div>

                <div class="label">{{ $isArabic ? 'مدير القسم المعتمد' : 'Approving Department Manager' }}</div>
                <div class="value">{{ $evaluation->manager?->name ?? '-' }}</div>
            </div>
        </div>
    </section>

    <section>
        <h2 class="header">{{ $isArabic ? 'معايير التقييم' : 'Evaluation Criteria' }}</h2>
        <div class="criteria-grid">
            @foreach ($criteriaLabels as $key => $label)
                @php $score = $evaluation->{$key}; @endphp
                <div class="criterion">
                    <span class="criterion-name">{{ $label }}</span>
                    <span class="criterion-score score-{{ $score ?? 0 }}">
                        {{ $scoreLabels[$score] ?? '-' }}
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <h2 class="header">{{ $isArabic ? 'ملاحظات المشرف' : 'Supervisor Comments' }}</h2>
        <div class="comments-box">{{ $evaluation->comments ?: ($isArabic ? 'لا توجد ملاحظات.' : 'No comments provided.') }}</div>
    </section>

    <section>
        <h2 class="header">{{ $isArabic ? 'النتيجة النهائية' : 'Final Result' }}</h2>
        <div class="totals">
            <div class="total-card">
                <div class="total-value">{{ $evaluation->total_score ?? 0 }} / {{ \App\Models\FinalEvaluation::MAX_SCORE }}</div>
                <div class="total-label">{{ $isArabic ? 'الدرجة الإجمالية' : 'Total Score' }}</div>
            </div>
            <div class="total-card">
                <div class="total-value">{{ $evaluation->percentage }}%</div>
                <div class="total-label">{{ $isArabic ? 'النسبة النهائية' : 'Final Percentage' }}</div>
            </div>
        </div>
    </section>

    <div class="signatures">
        <div class="signature-line">
            <div class="name">{{ $evaluation->supervisor?->name ?? '-' }}</div>
            {{ $isArabic ? 'توقيع المشرف' : 'Supervisor Signature' }}
        </div>
        <div class="signature-line">
            <div class="name">{{ $evaluation->manager?->name ?? '-' }}</div>
            {{ $isArabic ? 'توقيع مدير القسم' : 'Department Manager Signature' }}
        </div>
    </div>

    <footer class="page-footer">
        <span>{{ $documentRef }}</span>
        <span>Tadarab &copy; {{ now()->format('Y') }} - {{ $isArabic ? 'وثيقة سرية للاستخدام الرسمي فقط' : 'Confidential - Official Use Only' }}</span>
    </footer>
</body>
</html>

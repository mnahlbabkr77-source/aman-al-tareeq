<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Road Safety - أمان الطريق</title>
    <style>
        :root {
            --color-red: #D32F2F;      /* الأحمر: للتنبيه والخطر والحماية */
            --color-black: #1E1E1E;    /* الأسود: للطريق */
            --color-yellow: #FBC02D;   /* الأصفر: للتحذير */
            --color-white: #FFFFFF;    /* الأبيض: للوضوح والقراءة */
            --bg-light: #F4F6F8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--color-black);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background-color: var(--color-white);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
            padding: 40px 30px;
            text-align: center;
            border-top: 6px solid var(--color-red);
        }

        /* حاوية الشعار المرسوم */
        .logo-wrapper {
            margin: 0 auto 25px;
            width: 220px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-wrapper svg {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.15));
        }

        /* النصوص والشعار اللفظي */
        .brand-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--color-black);
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .brand-title span {
            color: var(--color-red);
        }

        .slogan {
            display: inline-block;
            background-color: var(--color-yellow);
            color: var(--color-black);
            font-weight: 700;
            font-size: 16px;
            padding: 6px 20px;
            border-radius: 50px;
            margin-top: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 6px rgba(251, 192, 45, 0.4);
        }

        /* قسم شرح دلالات الألوان */
        .color-legend {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            text-align: right;
            background-color: #FAFAFA;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #EEEEEE;
            margin-top: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
        }

        .color-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            margin-left: 8px;
            flex-shrink: 0;
            border: 1px solid rgba(0,0,0,0.2);
        }

        /* تحريك بسيط للتفاعل */
        .warning-sign {
            animation: pulse 2s infinite;
            transform-origin: center;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.06); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- الشعار البصري (SVG) مطابق لوصف المصممة -->
        <div class="logo-wrapper">
            <svg viewBox="0 0 200 220" xmlns="http://www.w3.org/2000/svg">
                <!-- 1. الدرع الأحمر: الحماية والأمان -->
                <path d="M100 10 L180 40 V105 C180 155 145 190 100 210 C55 190 20 155 20 105 V40 L100 10 Z" 
                      fill="#D32F2F" stroke="#1E1E1E" stroke-width="4"/>
                
                <!-- إطار داخلي أبيض للوضوح -->
                <path d="M100 18 L172 45 V105 C172 150 140 182 100 200 C60 182 28 150 28 105 V45 L100 18 Z" 
                      fill="none" stroke="#FFFFFF" stroke-width="2" opacity="0.8"/>

                <!-- 2. الطريق الأسود: مسار المستخدم -->
                <path d="M75 190 L90 95 H110 L125 190 Z" fill="#1E1E1E"/>
                <!-- خطوط الطريق البيضاء -->
                <line x1="100" y1="105" x2="100" y2="120" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                <line x1="100" y1="132" x2="100" y2="150" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round"/>
                <line x1="100" y1="165" x2="100" y2="185" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round"/>

                <!-- 3. السيارات: مستخدمو الطريق -->
                <!-- سيارة يسار -->
                <g transform="translate(76, 145)">
                    <rect x="0" y="5" width="16" height="10" rx="2" fill="#FFFFFF"/>
                    <path d="M2 5 L4 0 H12 L14 5 Z" fill="#FFFFFF"/>
                    <circle cx="4" cy="15" r="2.5" fill="#FBC02D"/>
                    <circle cx="12" cy="15" r="2.5" fill="#FBC02D"/>
                </g>

                <!-- سيارة يمين -->
                <g transform="translate(108, 125)">
                    <rect x="0" y="5" width="14" height="9" rx="2" fill="#FFFFFF"/>
                    <path d="M2 5 L4 1 H10 L12 5 Z" fill="#FFFFFF"/>
                    <circle cx="3.5" cy="14" r="2" fill="#FBC02D"/>
                    <circle cx="10.5" cy="14" r="2" fill="#FBC02D"/>
                </g>

                <!-- 4. علامة التحذير الصفراء: التنبيه المبكر قبل الوصول للخطر -->
                <g class="warning-sign">
                    <polygon points="100,32 128,82 72,82" fill="#FBC02D" stroke="#1E1E1E" stroke-width="3" stroke-linejoin="round"/>
                    <!-- علامة التعجب -->
                    <rect x="98" y="47" width="4" height="18" rx="2" fill="#1E1E1E"/>
                    <circle cx="100" cy="72" r="2.5" fill="#1E1E1E"/>
                </g>
            </svg>
        </div>

        <!-- اسم المشروع والشعار النصي -->
        <h1 class="brand-title">Road Safety - <span>أمان الطريق</span></h1>
        <div class="slogan">سلامتك أولاً</div>

        <!-- دليل الألوان المستخدمة حسب وصف المصممة -->
        <div class="color-legend">
            <div class="legend-item">
                <span class="color-dot" style="background-color: #D32F2F;"></span>
                <span>الأحمر: الحماية والتنبيه</span>
            </div>
            <div class="legend-item">
                <span class="color-dot" style="background-color: #1E1E1E;"></span>
                <span>الأسود: مسار الطريق</span>
            </div>
            <div class="legend-item">
                <span class="color-dot" style="background-color: #FBC02D;"></span>
                <span>الأصفر: التحذير المبكر</span>
            </div>
            <div class="legend-item">
                <span class="color-dot" style="background-color: #FFFFFF;"></span>
                <span>الأبيض: الوضوح والقراءة</span>
            </div>
        </div>
    </div>

</body>
</html>
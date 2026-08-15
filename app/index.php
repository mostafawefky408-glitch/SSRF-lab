<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>SSRF Lab - URL Preview Tool</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        h1 {
            margin-bottom: 40px;
        }
        .levels {
            display: flex;
            gap: 20px;
        }
        .level-btn {
            display: block;
            padding: 20px 40px;
            background: #1e293b;
            border: 2px solid #334155;
            border-radius: 10px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            transition: 0.2s;
        }
        .level-btn:hover {
            border-color: #38bdf8;
            background: #273449;
        }
        .desc {
            display: block;
            font-size: 13px;
            font-weight: normal;
            color: #94a3b8;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <h1>🔓 SSRF Lab — URL Preview Tool</h1>
    <div class="levels">
        <a href="level1.php" class="level-btn">
            Challenge Level 1
            <span class="desc">Blacklist ناقصة</span>
        </a>
        <a href="level2.php" class="level-btn">
            Challenge Level 2
            <span class="desc">Blind SSRF</span>
        </a>
        <a href="level3.php" class="level-btn">
            Challenge Level 3
            <span class="desc">Multi-layer Filtering</span>
        </a>
    </div>
</body>
</html>
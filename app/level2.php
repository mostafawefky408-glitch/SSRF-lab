<?php
$blacklist = [
    'localhost',
    '127.0.0.1',
    'internal-service',
];
$url = $_POST['url'] ?? '';
$message = '';

if (!empty($url)) {
    $lowerUrl = strtolower($url);
    $blocked = false;

    foreach ($blacklist as $pattern) {
        if (str_contains($lowerUrl, $pattern)) {
            $blocked = true;
            break;
        }
    }

    if (!$blocked) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_exec($ch);
        curl_close($ch);
    }

    // نفس الرسالة في كل الحالات مفيش أي تفاصيل عن النتيجة 
    // علشان الثغرة تبقي blind 
    $message = " Your request has been submitted and processed by our systems";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 2 - SSRF Lab</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px;
            min-height: 100vh;
            margin: 0;
        }
        h1 { margin-bottom: 5px; }
        .subtitle { color: #94a3b8; margin-bottom: 30px; }
        form {
            display: flex;
            gap: 10px;
            width: 100%;
            max-width: 600px;
        }
        input[type="text"] {
            flex: 1;
            padding: 12px 15px;
            border-radius: 8px;
            border: 2px solid #334155;
            background: #1e293b;
            color: #e2e8f0;
            font-size: 15px;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #38bdf8;
        }
        button {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            background: #38bdf8;
            color: #0f172a;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover { background: #0ea5e9; }
        .box {
            margin-top: 30px;
            width: 100%;
            max-width: 600px;
            background: #1e293b;
            border: 2px solid #4ade80;
            color: #bbf7d0;
            border-radius: 8px;
            padding: 20px;
        }
        a.back {
            margin-top: 30px;
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Challenge Level 2</h1>
    <div class="subtitle">URL Preview Tool — Blind SSRF</div>

    <form method="POST">
        <input type="text" name="url" placeholder="http://example.com" value="<?= htmlspecialchars($url) ?>">
        <button type="submit">Fetch</button>
    </form>

    <?php if ($message): ?>
        <div class="box"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <a href="index.php" class="back">← Back to levels</a>
</body>
</html>
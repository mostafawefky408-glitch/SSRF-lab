<?php
$url = $_POST['url'] ?? '';
$error = '';
$result = '';

if (!empty($url)) {
    $blocked = false;
    $blockReason = '';
    $finalUrl = $url;

    // الفلتر الأول: Scheme filter يمنع http بس يسيب https
    if (str_starts_with(strtolower($url), 'http://')) {
        $blocked = true;
        $blockReason = 'Input is forbidden';
    }

    // الفلتر التاني: Localhost blacklist
    if (!$blocked) {
$localhostBlacklist = [
    'localhost',
    '127.0.0.1',
    '0.0.0.0','::1','0x7f000001','2130706433','017700000001',
];        $lowerUrl = strtolower($url);
        foreach ($localhostBlacklist as $pattern) {
            if (str_contains($lowerUrl, $pattern)) {
                $blocked = true;
                $blockReason = 'Input is forbidden';
                break;
            }
        }
    }
    //الفلتر التالت: منع كلمة admin
    if (!$blocked) {
        $singleDecoded = urldecode($url);
        if (str_contains(strtolower($singleDecoded), 'admin')) {
            $blocked = true;
            $blockReason = 'Input is forbidden';
        } else {
            // السيرفر بيعمل decode تاني للـ path قبل ما يبعت الطلب
            $finalUrl = urldecode($singleDecoded);
        }
    }

    if ($blocked) {
        $error = " Blocked: " . $blockReason;
    } else {
        $ch = curl_init($finalUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $response = curl_exec($ch);
        $httpErr = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            $error = " Request failed: " . $httpErr;
        } else {
            $result = $response;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 3 - SSRF Lab</title>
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
            border-radius: 8px;
            padding: 20px;
            white-space: pre-wrap;
            word-break: break-word;
            font-family: monospace;
        }
        .error { border: 2px solid #f87171; color: #fca5a5; }
        .success { border: 2px solid #4ade80; color: #bbf7d0; }
        a.back {
            margin-top: 30px;
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Challenge Level 3</h1>
    <div class="subtitle">URL Preview Tool — Multi-layer Filtering</div>

    <form method="POST">
        <input type="text" name="url" placeholder="https://example.com" value="<?= htmlspecialchars($url) ?>">
        <button type="submit">Fetch</button>
    </form>

    <?php if ($error): ?>
        <div class="box error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result): ?>
        <div class="box success"><?= htmlspecialchars($result) ?></div>
    <?php endif; ?>

    <a href="index.php" class="back">← Back to levels</a>
</body>
</html>
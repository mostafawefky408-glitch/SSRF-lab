<?php
$blacklist = [
    'localhost',
    '127.0.0.1',
    'internal-service',
    '0x7f000001',
];

$url = $_POST['url'] ?? '';
$error = '';
$result = '';

if (!empty($url)) {
    $lowerUrl = strtolower($url);
    
    $blocked = false;

    foreach ($blacklist as $pattern) {
        if (str_contains($lowerUrl, $pattern)) {
            $blocked = true;

            break;
        }
    }

    if ($blocked) {
        $error = " Blocked: This URL contains a forbidden pattern  ";
    } else {
        $ch = curl_init($url);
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
    <title>Level 1 - SSRF Lab</title>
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
    <h1>Challenge Level 1</h1>
    <div class="subtitle">URL Preview Tool — Blacklist Filtering</div>

    <form method="POST">
        <input type="text" name="url" placeholder="http://example.com" value="<?= htmlspecialchars($url) ?>">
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
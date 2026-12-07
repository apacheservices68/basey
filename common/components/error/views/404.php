<?php
# 12062026 Self-contained 404 page (inline CSS, no assets, no data access) so it survives any backend outage.
$home = '/';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>404 - Page not found</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f6f7f9;color:#26303b;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
        main{text-align:center;padding:2rem;max-width:32rem}
        .code{font-size:7rem;font-weight:800;line-height:1;color:#e4572e;letter-spacing:-.04em}
        h1{font-size:1.5rem;margin:.75rem 0 .5rem}
        p{margin:0 0 1.75rem;color:#5b6773;line-height:1.5}
        a{display:inline-block;padding:.7rem 1.6rem;border-radius:.5rem;background:#26303b;color:#fff;text-decoration:none;font-weight:600}
        a:hover{background:#e4572e}
    </style>
</head>
<body>
<main>
    <div class="code">404</div>
    <h1>Page not found</h1>
    <p>The page you are looking for does not exist or is temporarily unavailable.<br>Không tìm thấy trang hoặc trang tạm thời không truy cập được.</p>
    <a href="<?= htmlspecialchars($home, ENT_QUOTES) ?>">Home / Về trang chủ</a>
</main>
</body>
</html>

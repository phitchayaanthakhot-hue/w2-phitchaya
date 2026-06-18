<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการแปลงหน่วย</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: sans-serif;
            background: #f4f4f2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border: 1px solid #e0ddd6;
            border-radius: 12px;
            padding: 2rem;
            width: 100%;
            max-width: 420px;
        }
        .subtitle { font-size: 13px; color: #999; text-transform: uppercase; letter-spacing: .05em; margin-bottom: .5rem; }
        h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin-bottom: 1.75rem; }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }
        .row:last-of-type { border-bottom: none; }
        .row-label { font-size: 14px; color: #888; }
        .row-value { font-size: 15px; font-weight: 500; color: #1a1a1a; display: flex; align-items: center; gap: 8px; }
        .badge {
            background: #eaf3de;
            color: #3b6d11;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 6px;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 1.25rem;
            font-size: 14px;
            color: #888;
            text-decoration: none;
        }
        .back-link:hover { color: #1a1a1a; }
    </style>
</head>
<body>
    <div class="card">
        <p class="subtitle">ผลการคำนวณ</p>
        <h1>แปลงนิ้วเป็นเซนติเมตร</h1>

        <?php
            $In = $_POST["in"];
            $change = $In * 2.54;
        ?>

        <div class="row">
            <span class="row-label">นิ้ว</span>
            <span class="row-value"><?php echo htmlspecialchars($In); ?> in</span>
        </div>
        <div class="row">
            <span class="row-label">เซนติเมตร</span>
            <span class="row-value">
                <?php echo round($change, 4); ?> cm
                <span class="badge">= <?php echo $In; ?> × 2.54</span>
            </span>
        </div>

        <a href="index.php" class="back-link">← กลับหน้าแรก</a>
    </div>
</body>
</html>
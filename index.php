<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงนิ้วเป็นเซนติเมตร</title>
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
        .tag {
            display: inline-block;
            background: #f4f4f2;
            border: 1px solid #e0ddd6;
            border-radius: 8px;
            font-size: 12px;
            color: #888;
            padding: 4px 10px;
            margin-bottom: 1.25rem;
        }
        .subtitle { font-size: 13px; color: #999; text-transform: uppercase; letter-spacing: .05em; margin-bottom: .5rem; }
        h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin-bottom: 1.75rem; }
        label { display: block; font-size: 14px; color: #666; margin-bottom: 8px; }
        .input-wrap { position: relative; margin-bottom: 1.5rem; }
        input[type="number"] {
            width: 100%;
            padding: 10px 40px 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: border-color .2s;
        }
        input[type="number"]:focus { border-color: #888; }
        .unit {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            font-size: 14px; color: #aaa; pointer-events: none;
        }
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
        }
        input[type="submit"]:hover { background: #333; }
    </style>
</head>
<body>
    <div class="card">
        <p class="tag">พิชญะ · BIT2/4 · เลขที่ 31 👽</p>
        <p class="subtitle">Unit Converter</p>
        <h1>แปลงนิ้วเป็นเซนติเมตร</h1>

        <form action="result.php" method="post">
            <label for="in-field">ระบุจำนวนนิ้ว</label>
            <div class="input-wrap">
                <input id="in-field" type="number" name="in" placeholder="0" step="any">
                <span class="unit">in</span>
            </div>
            <input type="submit" value="คำนวณ →">
        </form>
    </div>
</body>
</html>
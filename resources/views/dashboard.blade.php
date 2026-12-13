<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Fitur - PAW KEL.10</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: sans-serif;
            background-color: #f8fafc;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .wrapper {
            width: 100%;
            max-width: 520px;
            text-align: center;
        }
        h2 {
            margin: 0 0 20px;
            font-size: 22px;
            color: #0f172a;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .box {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            padding: 32px 16px;
            border-radius: 8px;
        }
        .bottom {
            margin-top: 22px;
        }
        .logout-btn {
            background: none;
            border: none;
            color: #dc2626;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: underline;
        }
        .login-link {
            color: #2563eb;
            font-size: 15px;
            font-weight: 600;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Pilih Fitur</h2>

        <div class="grid">
            <a href="/menus" class="box">Buku Menu</a>
            <a href="/meja" class="box">Master Meja &amp; Area</a>
            <a href="/staff" class="box">Staff &amp; Pegawai</a>
            <a href="/suppliers" class="box">Supplier Bahan Baku</a>
        </div>

        <div class="bottom">
            @auth
                <form method="POST" action="/logout" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="/login" class="login-link">Login</a>
            @endauth
        </div>
    </div>
</body>
</html>
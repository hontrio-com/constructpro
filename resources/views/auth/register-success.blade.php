<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cont Creat — ConstructPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .card {
            background:#fff;
            border-radius:16px;
            padding:50px;
            max-width:480px;
            width:90%;
            text-align:center;
            box-shadow:0 4px 24px rgba(0,0,0,0.07);
        }
        .icon {
            width:72px; height:72px;
            background:#f0fdf4;
            border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:36px;
            margin:0 auto 24px;
        }
        h1 { font-size:24px; font-weight:700; margin-bottom:10px; letter-spacing:-0.5px; }
        .sub { font-size:14px; color:#64748b; line-height:1.6; margin-bottom:28px; }
        .info-box {
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:10px;
            padding:16px 20px;
            text-align:left;
            margin-bottom:28px;
            font-size:13px;
        }
        .info-row { display:flex; justify-content:space-between; padding:5px 0; }
        .info-label { color:#64748b; }
        .info-value { font-weight:600; color:#0f172a; }
        .btn {
            display:inline-flex; align-items:center; justify-content:center;
            padding:12px 28px;
            background:#0f172a;
            color:#fff;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            text-decoration:none;
            width:100%;
        }
        .btn:hover { background:#1e293b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✅</div>
        <h1>Cont creat cu succes!</h1>
        <p class="sub">
            Firma <strong>{{ $company }}</strong> a fost înregistrată în platformă.
            Poți să te autentifici acum cu datele de administrator.
        </p>

        <div class="info-box">
            <div class="info-row">
                <span class="info-label">Firmă</span>
                <span class="info-value">{{ $company }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email admin</span>
                <span class="info-value">{{ $email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">ID Tenant</span>
                <span class="info-value">{{ $tenant }}</span>
            </div>
        </div>

        <a href="{{ route('login') }}" class="btn">Mergi la Login →</a>
    </div>
</body>
</html>
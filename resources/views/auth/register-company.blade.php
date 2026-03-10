<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Înregistrare Firmă — ConstructPro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; }

        .page { display:grid; grid-template-columns:1fr 1fr; min-height:100vh; }

        /* Stânga — Hero */
        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content:'';
            position:absolute;
            top:-100px; right:-100px;
            width:400px; height:400px;
            background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
            border-radius:50%;
        }
        .hero-logo {
            font-size:22px;
            font-weight:700;
            color:#fff;
            letter-spacing:-0.5px;
        }
        .hero-logo span { color:#64748b; }
        .hero-content { flex:1; display:flex; flex-direction:column; justify-content:center; padding:40px 0; }
        .hero-title {
            font-size:38px;
            font-weight:700;
            color:#fff;
            line-height:1.2;
            margin-bottom:20px;
            letter-spacing:-1px;
        }
        .hero-title em { color:#64748b; font-style:normal; }
        .hero-desc { font-size:15px; color:#94a3b8; line-height:1.7; margin-bottom:40px; }
        .hero-features { display:flex; flex-direction:column; gap:14px; }
        .feature {
            display:flex; align-items:center; gap:12px;
            font-size:14px; color:#cbd5e1;
        }
        .feature-icon {
            width:32px; height:32px;
            background:rgba(255,255,255,0.06);
            border-radius:8px;
            display:flex; align-items:center; justify-content:center;
            font-size:16px; flex-shrink:0;
        }
        .hero-footer { font-size:12px; color:#475569; }

        /* Dreapta — Form */
        .form-side {
            background:#fff;
            padding:50px 50px;
            overflow-y:auto;
            display:flex;
            flex-direction:column;
        }
        .form-header { margin-bottom:32px; }
        .form-title { font-size:24px; font-weight:700; color:#0f172a; letter-spacing:-0.5px; }
        .form-subtitle { font-size:14px; color:#64748b; margin-top:6px; }

        .section-label {
            font-size:11px;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:1px;
            color:#94a3b8;
            margin:24px 0 14px;
            padding-bottom:8px;
            border-bottom:1px solid #f1f5f9;
        }
        .section-label:first-of-type { margin-top:0; }

        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-group { margin-bottom:14px; }
        .form-label { display:block; font-size:12.5px; font-weight:500; color:#374151; margin-bottom:5px; }
        .form-input {
            width:100%; padding:9px 12px;
            border:1px solid #e2e8f0;
            border-radius:8px;
            font-size:13.5px;
            font-family:'Inter',sans-serif;
            color:#0f172a;
            outline:none;
            transition:border-color .15s;
        }
        .form-input:focus { border-color:#0f172a; }
        .form-error { font-size:11.5px; color:#dc2626; margin-top:4px; }

        .btn-submit {
            width:100%;
            padding:12px;
            background:#0f172a;
            color:#fff;
            border:none;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            font-family:'Inter',sans-serif;
            cursor:pointer;
            margin-top:8px;
            transition:background .15s;
        }
        .btn-submit:hover { background:#1e293b; }

        .login-link {
            text-align:center;
            margin-top:20px;
            font-size:13px;
            color:#64748b;
        }
        .login-link a { color:#0f172a; font-weight:600; text-decoration:none; }

        .alert-error {
            background:#fef2f2;
            border:1px solid #fecaca;
            color:#dc2626;
            padding:12px 16px;
            border-radius:8px;
            font-size:13px;
            margin-bottom:20px;
        }

        .password-hint { font-size:11px; color:#94a3b8; margin-top:4px; }
    </style>
</head>
<body>
<div class="page">

    {{-- Hero stânga --}}
    <div class="hero">
        <div class="hero-logo">Construct<span>Pro</span></div>

        <div class="hero-content">
            <div class="hero-title">
                Gestionează<br>
                <em>angajații și</em><br>
                șantierele tale
            </div>
            <div class="hero-desc">
                Platformă completă pentru firme de construcții. Pontaj, documente, concedii — totul într-un singur loc.
            </div>
            <div class="hero-features">
                <div class="feature">
                    <div class="feature-icon">👷</div>
                    <div>Gestionare angajați și contracte</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">⏱️</div>
                    <div>Pontaj zilnic și lunar în masă</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">📄</div>
                    <div>Documente PDF generate automat</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">🏗️</div>
                    <div>Management șantiere și echipe</div>
                </div>
            </div>
        </div>

        <div class="hero-footer">© {{ date('Y') }} ConstructPro. Toate drepturile rezervate.</div>
    </div>

    {{-- Form dreapta --}}
    <div class="form-side">
        <div class="form-header">
            <div class="form-title">Creează cont gratuit</div>
            <div class="form-subtitle">Configurare în 2 minute. Fără card de credit.</div>
        </div>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('register.company.store') }}">
            @csrf

            <div class="section-label">Date Firmă</div>

            <div class="form-group">
                <label class="form-label">Denumire Firmă *</label>
                <input type="text" name="company_name" class="form-input"
                    value="{{ old('company_name') }}" required
                    placeholder="ex: SC Construct SRL">
                @error('company_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">CUI *</label>
                    <input type="text" name="cui" class="form-input"
                        value="{{ old('cui') }}" required
                        placeholder="ex: RO12345678">
                    @error('cui')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Director General *</label>
                    <input type="text" name="director_name" class="form-input"
                        value="{{ old('director_name') }}" required
                        placeholder="Prenume Nume">
                    @error('director_name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Oraș</label>
                    <input type="text" name="city" class="form-input"
                        value="{{ old('city') }}" placeholder="ex: Cluj-Napoca">
                </div>
                <div class="form-group">
                    <label class="form-label">Județ</label>
                    <input type="text" name="county" class="form-input"
                        value="{{ old('county') }}" placeholder="ex: Cluj">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email Firmă *</label>
                    <input type="email" name="contact_email" class="form-input"
                        value="{{ old('contact_email') }}" required
                        placeholder="office@firma.ro">
                    @error('contact_email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="contact_phone" class="form-input"
                        value="{{ old('contact_phone') }}" placeholder="0740 000 000">
                </div>
            </div>

            <div class="section-label">Cont Administrator</div>

            <div class="form-group">
                <label class="form-label">Nume Complet *</label>
                <input type="text" name="admin_name" class="form-input"
                    value="{{ old('admin_name') }}" required
                    placeholder="Prenume Nume">
                @error('admin_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email Administrator *</label>
                <input type="email" name="admin_email" class="form-input"
                    value="{{ old('admin_email') }}" required
                    placeholder="admin@firma.ro">
                @error('admin_email')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Parolă *</label>
                    <input type="password" name="admin_password" class="form-input" required>
                    <div class="password-hint">Minim 8 caractere</div>
                    @error('admin_password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmă Parola *</label>
                    <input type="password" name="admin_password_confirmation" class="form-input" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Creează Contul →
            </button>

        </form>

        <div class="login-link">
            Ai deja cont? <a href="{{ route('login') }}">Autentifică-te</a>
        </div>
    </div>

</div>
</body>
</html>
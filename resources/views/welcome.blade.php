<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: "Open Sans", "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #eff6ff 0%, #f6f9ff 60%, #ffffff 100%);
            min-height: 100vh;
            color: #1a1a1a;
        }

        .hero {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px 24px;
        }

        .hero-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 48px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand img { height: 52px; }

        .brand-text h1 {
            font-size: 18px;
            font-weight: 700;
            color: #1e3a8a;
            margin: 0;
            line-height: 1.3;
        }

        .brand-text span {
            font-size: 13px;
            color: #6b7280;
        }

        .hero-main {
            text-align: center;
            padding: 24px 0 56px;
        }

        .hero-main h2 {
            font-size: 34px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 14px;
        }

        .hero-main p {
            font-size: 16px;
            color: #555;
            max-width: 620px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        .btn-login {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            padding: 12px 36px;
            border-radius: 8px;
            font-size: 16px;
            border: none;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-login:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.32);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            max-width: 1000px;
            margin: 0 auto 56px;
        }

        .feature-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px 20px;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.06);
            border: 1px solid #eef2ff;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .feature-card h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #1a1a1a;
        }

        .feature-card p {
            font-size: 13px;
            color: #6b7280;
            margin: 0;
            line-height: 1.5;
        }

        footer {
            text-align: center;
            padding: 24px;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="hero-top">
            <div class="brand">
                <img src="{{ asset('assets/img/logo.png') }}" alt="UNCST">
                <div class="brand-text">
                    <h1>UNCST</h1>
                    <span>Human Resource Management System</span>
                </div>
            </div>
            <a href="{{ route('login') }}" class="btn btn-login">Sign In</a>
        </div>

        <div class="hero-main">
            <h2>Welcome to the UNCST HRMIS</h2>
            <p>
                The Uganda National Council for Science &amp; Technology's human resource
                platform — leave, appraisals, attendance, recruitment, and more, all in
                one place.
            </p>
            <a href="{{ route('login') }}" class="btn btn-login">Sign In to Continue</a>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">👤</div>
                <h3>Employee Management</h3>
                <p>Records, contracts, and qualifications in one profile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🗓️</div>
                <h3>Leave &amp; Roster</h3>
                <p>Apply, approve, and schedule leave with a shared calendar view.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Appraisals</h3>
                <p>Multi-stage review and approval, tracked end to end.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🕒</div>
                <h3>Attendance</h3>
                <p>Badge-based clock in/out, synced automatically.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Recruitment</h3>
                <p>Post openings, screen applicants, and manage approvals.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Salary Advances</h3>
                <p>Request, review, and approve advances with a full audit trail.</p>
            </div>
        </div>
    </div>

    <footer>
        &copy; {{ now()->year }} Uganda National Council for Science &amp; Technology
    </footer>
</body>
</html>

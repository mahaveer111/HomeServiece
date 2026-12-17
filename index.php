<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeService - Local Service Marketplace</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { margin: 0; background: #f3f4f6; color: #1f2937; display: flex; flex-direction: column; min-height: 100vh; }
        .header { background: #111827; color: #fff; padding: 34px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 30px; }
        .header p { margin: 8px 0 0; color: #9ca3af; font-size: 15px; }
        .container { max-width: 1120px; width: 100%; margin: 45px auto; padding: 0 18px; flex: 1; }
        
        /* 3 Cards & Buttons Side-by-Side in 1 Line */
        .row-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            align-items: stretch;
        }
        .card {
            background: #fff;
            padding: 28px 22px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            text-align: center;
            border-top: 5px solid #2563eb;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 22px rgba(0,0,0,0.12); }
        .card.prov { border-top-color: #16a34a; }
        .card.adm { border-top-color: #111827; }
        .card h2 { margin: 12px 0 8px; font-size: 20px; }
        .card p { font-size: 14px; color: #4b5563; line-height: 1.5; margin: 0 0 22px; }
        
        .btn {
            display: block;
            width: 100%;
            padding: 13px 16px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
        }
        .btn:hover { background: #1d4ed8; }
        .btn.green { background: #16a34a; }
        .btn.green:hover { background: #15803d; }
        .btn.dark { background: #111827; }
        .btn.dark:hover { background: #374151; }

        .footer { background: #111827; color: #f9fafb; text-align: center; padding: 16px; font-size: 13px; }
        .tag { color: #38bdf8; font-weight: bold; margin-top: 4px; }

        /* Mobile screen par automatic 1 column ma neat adjust thase */
        @media (max-width: 780px) {
            .row-3 { grid-template-columns: 1fr; gap: 16px; }
            .container { margin: 24px auto; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>🏠 HomeService Portal</h1>
    <p>Trusted Local Professionals Across All States, Cities & Rural Areas</p>
</div>

<div class="container">
    <div class="row-3">
        <div class="card">
            <div>
                <div style="font-size:40px;">👤</div>
                <h2>Customer Portal</h2>
                <p>Search verified workers by State, City or Rural Area, book services with OTP security, manage addresses & download receipts.</p>
            </div>
            <a href="customer/index.php" class="btn">Open Customer Panel</a>
        </div>

        <div class="card prov">
            <div>
                <div style="font-size:40px;">🛠️</div>
                <h2>Provider / Worker Portal</h2>
                <p>Register with ID & OTP verification, manage online availability, accept customer bookings, and complete jobs via OTP.</p>
            </div>
            <a href="provider/login.php" class="btn green">Open Provider Panel</a>
        </div>

        <div class="card adm">
            <div>
                <div style="font-size:40px;">🛡️</div>
                <h2>Master Admin Panel</h2>
                <p>Verify worker KYC documents, manage work categories, resolve customer issue reports, and monitor all bookings.</p>
            </div>
            <a href="admin/login.php" class="btn dark">Open Admin Panel</a>
        </div>
    </div>
</div>

<div class="footer">
    <div>&copy; 2026 HomeService Platform | All Rights Reserved</div>
    <div class="tag">Launched by Vyas Ayush</div>
</div>

</body>
</html>
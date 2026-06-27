<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed — WHOLESALER</title>
    <link rel="stylesheet" href="src/output.css">
    <link rel="stylesheet" href="src/input.css">
    <style>
        body { background: #f8fafc; padding-top: 0; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 48px 20px; }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 52px 44px;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0,0,0,.09);
        }
        .checkmark {
            width: 72px;
            height: 72px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .checkmark svg { width: 36px; height: 36px; }
        h1 { font-size: 26px; font-weight: 900; color: #1e293b; margin-bottom: 10px; }
        p  { font-size: 15px; color: #64748b; line-height: 1.6; margin-bottom: 32px; }
        .actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-primary { display: inline-block; padding: 12px 26px; background: #1d4ed8; color: #fff; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-primary:hover { background: #1e40af; }
        .btn-secondary { display: inline-block; padding: 12px 26px; background: #f1f5f9; color: #1e293b; border-radius: 10px; font-size: 14px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-secondary:hover { background: #e2e8f0; }
        .divider { width: 48px; height: 3px; background: #1d4ed8; border-radius: 2px; margin: 16px auto 24px; }
    </style>
</head>
<body>

    <!-- Nav -->
    <header class="shadow-md bg-white" style="position:sticky;top:0;z-index:100">
        <section class="py-2 bg-[#007bff] text-white text-right px-10">
            <p class="text-sm">
                <strong class="mx-3">Address:</strong>SWF New York 185669
                <strong class="mx-3">Contact No:</strong>****
            </p>
        </section>
        <div class="flex items-center justify-between px-10 py-4 bg-white min-h-[70px]">
            <a href="home.html" class="logo" style="text-decoration:none">WHOLESALER</a>
            <ul class="flex gap-x-5">
                <li><a href="home.html"        class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Home</a></li>
                <li><a href="products.php"     class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Products</a></li>
                <li><a href="contact.html"     class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Contact</a></li>
                <li><a href="view_order.php"   class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Track Order</a></li>
                <li><a href="admin_login.html" class="hover:text-[#007bff] text-[#333] font-bold text-[15px]">Admin</a></li>
            </ul>
        </div>
    </header>

    <main>
        <div class="card">
            <div class="checkmark">
                <svg viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h1>Order Confirmed!</h1>
            <div class="divider"></div>
            <p>
                Thank you for your order. Our team will review it and get in touch
                with you shortly to confirm delivery details.
            </p>
            <div class="actions">
                <a href="products.php" class="btn-primary">Continue Shopping</a>
                <a href="view_order.php" class="btn-secondary">Track My Order</a>
            </div>
        </div>
    </main>

    <footer style="background:#1e293b;color:#94a3b8;text-align:center;padding:24px 20px;font-size:13px">
        &copy; 2024 WHOLESALER. All rights reserved.
    </footer>

</body>
</html>

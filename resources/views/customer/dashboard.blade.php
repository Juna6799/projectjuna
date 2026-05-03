<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #ff6b6b;
            --accent2: #ff8e53;
            --dark: #1e3c72;
            --light: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light);
        }

        .wrapper {
            display: flex;
            height: 100%;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            color: white;
            padding: 30px 20px;
            overflow-y: auto;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            z-index: 1000;
            box-shadow: 2px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }

        .nav-menu {
            list-style: none;
            padding: 0;
        }

        .nav-item {
            margin-bottom: 20px;
        }

        .nav-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-link.active {
            background: linear-gradient(90deg, var(--accent) 0%, var(--accent2) 100%);
            color: white;
        }

        .main {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .navbar-top {
            background: white;
            padding: 20px 30px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .navbar-top h5 {
            margin: 0;
            color: var(--dark);
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }

        .logout-btn {
            background: linear-gradient(90deg, var(--accent) 0%, var(--accent2) 100%);
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255,107,107,0.3);
        }

        .content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 15px;
            padding: 40px;
            color: white;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            box-shadow: 0 8px 25px rgba(102,126,234,0.25);
        }

        .hero-text h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .hero-text p {
            font-size: 14px;
            opacity: 0.95;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-shop {
            background: linear-gradient(90deg, var(--accent) 0%, var(--accent2) 100%);
            color: white;
        }

        .btn-shop:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,107,107,0.3);
            color: white;
            text-decoration: none;
        }

        .btn-orders {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-orders:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }

        .hero-box {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .hero-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .hero-box strong {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .hero-box p {
            font-size: 13px;
            margin: 0;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .stat-blue { border-left-color: var(--primary); }
        .stat-orange { border-left-color: var(--accent2); }
        .stat-green { border-left-color: #2ecc71; }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
        }

        .tips {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .tips h4 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 18px;
            font-size: 16px;
        }

        .tips p {
            color: #666;
            font-size: 13px;
            margin: 10px 0;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .sidebar { width: 0; padding: 0; }
            .main { margin-left: 0; }
            .hero { grid-template-columns: 1fr; gap: 20px; }
            .stats { grid-template-columns: 1fr; }
            .hero-text h2 { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <div class="sidebar-brand">🛍️ ShopHub</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('customer.dashboard') }}" class="nav-link active">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('customer.products') }}" class="nav-link">
                        <i class="bi bi-bag-check"></i> Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('customer.cart') }}" class="nav-link">
                        <i class="bi bi-cart3"></i> Keranjang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('customer.orders') }}" class="nav-link">
                        <i class="bi bi-receipt"></i> Pesanan
                    </a>
                </li>
            </ul>
        </div>

        <div class="main">
            <div class="navbar-top">
                <h5>Dashboard</h5>
                <div class="user-profile">
                    <div class="avatar">{{ Str::upper(Str::substr(Auth::user()?->name ?? 'U', 0, 1)) }}</div>
                    <div>
                        <div class="user-name">{{ Auth::user()?->name ?? 'Guest' }}</div>
                        <form action="{{ route('logout') }}" method="POST" style="margin-top: 6px;">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="hero">
                    <div class="hero-text">
                        <h2>Selamat Datang! 👋</h2>
                        <p>Kelola pembelian Anda, lacak pesanan, dan nikmati pengalaman berbelanja terbaik dengan produk pilihan kami.</p>
                        <div class="hero-buttons">
                            <a href="{{ route('customer.products') }}" class="btn btn-shop">
                                <i class="bi bi-bag-plus"></i> Mulai Belanja
                            </a>
                            <a href="{{ route('customer.orders') }}" class="btn btn-orders">
                                <i class="bi bi-list-check"></i> Lihat Pesanan
                            </a>
                        </div>
                    </div>
                    <div class="hero-box">
                        <div class="hero-icon">🎁</div>
                        <strong>Penawaran Spesial</strong>
                        <p>Dapatkan diskon 50% untuk pembelian hari ini!</p>
                    </div>
                </div>

                <div class="stats">
                    <div class="stat stat-blue">
                        <div class="stat-icon">🛒</div>
                        <div class="stat-label">Total Pesanan</div>
                        <div class="stat-value">12</div>
                    </div>
                    <div class="stat stat-orange">
                        <div class="stat-icon">💰</div>
                        <div class="stat-label">Total Pengeluaran</div>
                        <div class="stat-value">Rp 2.5M</div>
                    </div>
                    <div class="stat stat-green">
                        <div class="stat-icon">⭐</div>
                        <div class="stat-label">Rating Anda</div>
                        <div class="stat-value">4.8/5</div>
                    </div>
                </div>

                <div class="tips">
                    <h4>💡 Tips Berbelanja Cerdas</h4>
                    <p>✓ Pantau pesanan Anda secara real-time di menu Pesanan</p>
                    <p>✓ Gunakan kode promo untuk mendapatkan diskon tambahan</p>
                    <p>✓ Jangan lewatkan flash sale setiap hari Jumat pukul 10 pagi</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

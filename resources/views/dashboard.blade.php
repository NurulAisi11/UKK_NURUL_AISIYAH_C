<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            color: #333;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 20px;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card-soft {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.06);
            transition: 0.2s;
        }

        .card-soft:hover {
            transform: translateY(-5px);
        }

        .btn-logout {
            background: #ef4444;
            color: white;
            border: none;
        }

        .btn-logout:hover {
            background: #dc2626;
        }

        .menu-item {
            padding: 8px 0;
            color: #555;
        }

        .menu-item:hover {
            color: #000;
            cursor: pointer;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>⚡ MyPanel</h4>
    <hr>

    <div class="menu-item">🏠 Dashboard</div>
    <div class="menu-item">📊 Statistik</div>
    <div class="menu-item">⚙️ Settings</div>

    <a href="/logout" class="btn btn-logout w-100 mt-4">Logout</a>
</div>

<!-- Content -->
<div class="content">

    <h2>Perpustakaan Digital</h2>
    <p class="text-muted">Peminjaman Buku</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card card-soft p-3">
                <h6 class="text-muted">Peminjam</h6>
                <h2>128</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft p-3">
                <h6 class="text-muted">Transaksi</h6>
                <h2>54</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft p-3">
                <h6 class="text-muted">Income</h6>
                <h2>Rp 2.1M</h2>
            </div>
        </div>
    </div>

</div>

</body>
</html>
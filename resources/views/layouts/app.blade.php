<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp System | Premium Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #25D366; /* WhatsApp Green */
            --dark-bg: #0f172a;
            --light-soft: #f8fafc;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-soft);
            color: var(--text-main);
        }

        /* Premium Navbar */
        .navbar {
            background: var(--dark-bg) !important;
            padding: 1rem 0;
            border-bottom: 3px solid var(--primary-color);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link-custom {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        .nav-link-custom:hover {
            color: var(--primary-color);
            background: rgba(255,255,255,0.05);
        }

        /* Card & UI Enhancements */
        .premium-card {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .premium-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .btn-premium {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border: none;
        }

        .alert-premium {
            border-radius: 12px;
            border: none;
            background-color: #dcfce7;
            color: #166534;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="bi bi-whatsapp text-success"></i> WASystem
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto gap-2">
                <a href="/" class="nav-link nav-link-custom"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                <a href="/customers" class="nav-link nav-link-custom"><i class="bi bi-people me-1"></i> Customers</a>
                <a href="/orders" class="nav-link nav-link-custom"><i class="bi bi-cart me-1"></i> Orders</a>
                <a href="/whatsapp-logs" class="nav-link nav-link-custom"><i class="bi bi-journal-text me-1"></i> Logs</a>
                <a href="#" class="btn btn-premium ms-lg-3 btn-sm">New Alert</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    @if(session('success'))
        <div class="alert alert-premium alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ARD\'S Coffee - Point of Sales') ?></title>

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --coffee-dark: #2C1A12;
            --coffee-primary: #5D4037;
            --coffee-accent: #D7A86E;
            --coffee-cream: #F8F5F2;
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--coffee-cream);
            color: #2b2b2b;
        }
        .sidebar-desktop {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--coffee-dark);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
        }
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 991.98px) {
            .sidebar-desktop {
                display: none;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
        .brand-box {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .nav-coffee .nav-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 10px;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }
        .nav-coffee .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .nav-coffee .nav-link.active {
            background-color: var(--coffee-accent);
            color: #24150E;
            font-weight: 600;
        }
        .btn-coffee {
            background-color: var(--coffee-primary);
            border-color: var(--coffee-primary);
            color: #fff;
        }
        .btn-coffee:hover {
            background-color: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: #fff;
        }
        .badge-coffee {
            background-color: #EFEBE9;
            color: var(--coffee-dark);
            border: 1px solid #D7CCC8;
        }
        .stat-card {
            border: none;
            border-radius: 14px;
            transition: transform 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .menu-thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5e0dc;
        }
        .menu-placeholder {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background-color: #EFEBE9;
            color: var(--coffee-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            border: 1px solid #D7CCC8;
        }
    </style>
</head>
<body>
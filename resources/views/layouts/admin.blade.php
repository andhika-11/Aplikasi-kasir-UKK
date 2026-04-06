<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background-color: #f3f4f6;
        }

        /* --- LAYOUT UTAMA --- */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* --- SIDEBAR STYLE (Kita panggil di sini agar rapi) --- */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); /* Gradasi Biru */
            color: white;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Profil Admin */
        .sidebar-profile {
            padding: 2rem 1.5rem;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .avatar-circle {
            width: 70px;
            height: 70px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin: 0 auto 0.8rem auto;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 2rem;
            border: 2px solid rgba(255,255,255,0.3);
        }

        /* Menu Item */
        .list-group-item {
            background-color: transparent;
            color: rgba(255, 255, 255, 0.85);
            border: none;
            padding: 12px 25px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            cursor: pointer;
        }
        .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
            border-left: 4px solid #fff;
        }

        /* Icon Panah Dropdown */
        .list-group-item i.bi-chevron-down {
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }
        .list-group-item.collapsed .bi-chevron-down {
            transform: rotate(0deg);
        }
        .list-group-item:not(.collapsed) .bi-chevron-down {
            transform: rotate(180deg);
        }

        /* Submenu Style */
        .submenu-link {
            padding-left: 3.5rem;
            font-size: 0.9rem;
            background-color: rgba(0, 0, 0, 0.15);
            color: rgba(255, 255, 255, 0.7) !important;
        }
        .submenu-link:hover {
            color: white !important;
            background-color: rgba(0, 0, 0, 0.25);
        }

        /* Tombol Logout */
        .logout-container {
            margin-top: auto;
            padding: 1.5rem;
        }
        .btn-logout {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 10px;
            border-radius: 8px;
            transition: all 0.2s;
            text-align: left;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .btn-logout:hover {
            background-color: #ef4444;
            border-color: #ef4444;
        }

        /* --- CONTENT WRAPPER --- */
        #page-content-wrapper {
            width: 100%;
            flex-grow: 1;
        }
        .navbar-light {
            background-color: white !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -260px;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">

        @include('layouts.sidebar')

        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 d-md-none" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>

                    <h5 class="mb-0 fw-bold text-secondary">
                        @yield('page-title', 'Dashboard Overview')
                    </h5>
                </div>
            </nav>

            @yield('content')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");

        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    </script>
</body>
</html> --}}

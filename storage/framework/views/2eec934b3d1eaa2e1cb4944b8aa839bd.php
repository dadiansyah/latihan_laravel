<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Sistem Akademik'); ?></title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* BODY */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a, #2563eb, #60a5fa);
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #1e3a8a, #1d4ed8);
            padding: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        /* BRAND */
        .navbar-brand {
            color: white;
            text-decoration: none;
            font-size: 20px;
            font-weight: 600;
            padding: 18px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 24px;
        }

        /* MENU */
        .navbar-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        .navbar-menu li a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
        }

        .navbar-menu li a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-bottom-color: #60a5fa;
        }

        .navbar-menu li a.active {
            background: rgba(255, 255, 255, 0.15);
            border-bottom-color: #22c55e;
            color: white;
        }

        /* HAMBURGER */
        .navbar-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 10px;
        }

        /* CONTENT */
        .content {
            padding: 30px 15px;
            min-height: calc(100vh - 60px);
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
            }

            .navbar-toggle {
                display: block;
            }

            .navbar-menu {
                flex-direction: column;
                width: 100%;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
                gap: 0;
            }

            .navbar-menu.show {
                max-height: 500px;
            }

            .navbar-menu li a {
                padding: 15px 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .navbar-brand {
                font-size: 18px;
            }
        }

        /* CUSTOM STYLES */
        <?php echo $__env->yieldContent('styles'); ?>
    </style>

    <?php echo $__env->yieldPushContent('extra-styles'); ?>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="/" class="navbar-brand">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Sistem Akademik</span>
            </a>

            <button class="navbar-toggle" onclick="toggleMenu()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <ul class="navbar-menu" id="navbarMenu">
                <li>
                    <a href="/" class="<?php echo e(Request::is('/') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-home"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/siswa" class="<?php echo e(Request::is('siswa*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-user-graduate"></i>
                        Siswa
                    </a>
                </li>
                <li>
                    <a href="/buku" class="<?php echo e(Request::is('buku*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-book"></i>
                        Buku
                    </a>
                </li>
                <li>
                    <a href="/penerbit" class="<?php echo e(Request::is('penerbit*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-building"></i>
                        Penerbit
                    </a>
                </li>
                <li>
                    <a href="/penulis" class="<?php echo e(Request::is('penulis*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-pen-nib"></i>
                        Penulis
                    </a>
                </li>
                <li>
                    <a href="/petugas" class="<?php echo e(Request::is('petugas*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-user-tie"></i>
                        Petugas
                    </a>
                </li>
                <li>
                    <a href="/pinjam" class="<?php echo e(Request::is('pinjam*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-hand-holding-hand"></i>
                        Pinjam
                    </a>
                </li>
                <li>
                    <a href="/pinjamdetail" class="<?php echo e(Request::is('pinjamdetail*') ? 'active' : ''); ?>">
                        <i class="fa-solid fa-hand-holding-hand"></i>
                        Pinjam
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('navbarMenu');
            menu.classList.toggle('show');
        }

        // Close menu when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const navbar = document.querySelector('.navbar');
            const menu = document.getElementById('navbarMenu');
            const toggle = document.querySelector('.navbar-toggle');
            
            if (!navbar.contains(event.target) && menu.classList.contains('show')) {
                menu.classList.remove('show');
            }
        });

        <?php echo $__env->yieldPushContent('scripts'); ?>
    </script>

</body>
</html><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/layouts/master.blade.php ENDPATH**/ ?>
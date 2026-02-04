<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman Baru - Library System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-purple: #8b5cf6;
            --secondary-purple: #7c3aed;
            --light-purple: #a78bfa;
            --dark-purple: #6d28d9;
            --neon-purple: #c084fc;
            --white: #ffffff;
            --light-gray: #f0f4f8;
            --border-gray: #e1e8ed;
            --text-dark: #1a1a2e;
            --text-light: #6b7280;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e1b4b 0%, #4c1d95 50%, #7e22ce 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(192, 132, 252, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(167, 139, 250, 0.1) 0%, transparent 50%);
            animation: bgPulse 15s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes bgPulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* Floating Particles */
        .particle {
            position: fixed;
            width: 3px;
            height: 3px;
            background: rgba(192, 132, 252, 0.6);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
            animation: float 20s infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        .container {
            max-width: 700px;
            width: 100%;
            position: relative;
            z-index: 10;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 
                0 30px 90px rgba(0, 0, 0, 0.3),
                0 0 40px rgba(139, 92, 246, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.5);
            overflow: hidden;
            animation: cardEntrance 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(50px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--secondary-purple) 100%);
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255, 255, 255, 0.03) 10px,
                rgba(255, 255, 255, 0.03) 20px
            );
            animation: headerPattern 20s linear infinite;
        }

        @keyframes headerPattern {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .back-button {
            position: absolute;
            top: 30px;
            left: 30px;
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            border: 2px solid rgba(255, 255, 255, 0.3);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(-5px) scale(1.1);
            box-shadow: 0 5px 20px rgba(139, 92, 246, 0.4);
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .card-header h1 {
            color: var(--white);
            font-family: 'Orbitron', sans-serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
            letter-spacing: 1px;
        }

        .card-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .card-body {
            padding: 45px;
        }

        .alert {
            padding: 18px 22px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-size: 14px;
            border-left: 4px solid;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee, #fdd);
            border-left-color: #dc2626;
            color: #991b1b;
        }

        .alert-danger strong {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .alert-danger ul {
            margin-left: 20px;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-family: 'Orbitron', sans-serif;
        }

        .required {
            color: var(--primary-purple);
            margin-left: 3px;
            font-size: 16px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-purple);
            font-size: 18px;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 16px 18px 16px 50px;
            font-size: 15px;
            border: 2px solid var(--border-gray);
            border-radius: 15px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background: var(--white);
            position: relative;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-purple);
            background: var(--white);
            box-shadow: 
                0 0 0 4px rgba(139, 92, 246, 0.1),
                0 8px 20px rgba(139, 92, 246, 0.15);
            transform: translateY(-2px);
        }

        .form-control:focus ~ .input-icon {
            color: var(--neon-purple);
            transform: translateY(-50%) scale(1.1);
        }

        .form-control::placeholder {
            color: var(--text-light);
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238b5cf6' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
        }

        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--secondary-purple) 100%);
            color: var(--white);
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 8px 25px rgba(139, 92, 246, 0.4),
                0 0 20px rgba(139, 92, 246, 0.2);
            margin-top: 15px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 12px 35px rgba(139, 92, 246, 0.6),
                0 0 30px rgba(139, 92, 246, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        /* Decorative Elements */
        .deco-line {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-purple), var(--neon-purple));
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 30px 25px;
            }

            .card-header {
                padding: 30px 25px;
            }

            .card-header h1 {
                font-size: 26px;
            }

            .back-button {
                width: 40px;
                height: 40px;
                top: 25px;
                left: 25px;
                font-size: 18px;
            }

            .form-control {
                padding: 14px 16px 14px 45px;
            }
        }

        /* Glow effect on hover */
        .form-control:hover {
            border-color: var(--light-purple);
        }
    </style>
</head>
<body>
    <!-- Floating Particles -->
    <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
    <div class="particle" style="left: 20%; animation-delay: 2s;"></div>
    <div class="particle" style="left: 30%; animation-delay: 4s;"></div>
    <div class="particle" style="left: 40%; animation-delay: 1s;"></div>
    <div class="particle" style="left: 50%; animation-delay: 3s;"></div>
    <div class="particle" style="left: 60%; animation-delay: 5s;"></div>
    <div class="particle" style="left: 70%; animation-delay: 2.5s;"></div>
    <div class="particle" style="left: 80%; animation-delay: 4.5s;"></div>
    <div class="particle" style="left: 90%; animation-delay: 1.5s;"></div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <a href="<?php echo e(route('pinjam.index')); ?>" class="back-button" title="Kembali">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="header-content">
                    <div class="header-icon">
                        <i class="fa-solid fa-handshake" style="font-size: 30px; color: white;"></i>
                    </div>
                    <h1>TAMBAH PEMINJAMAN</h1>
                    <div class="deco-line"></div>
                    <p>Input Data Peminjaman Buku Baru</p>
                </div>
            </div>

            <div class="card-body">
                <!-- Alert Error -->
                <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <strong><i class="fa-solid fa-triangle-exclamation"></i> Oops!</strong> Ada kesalahan yang perlu diperbaiki:
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="<?php echo e(route('pinjam.store')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Siswa -->
                    <div class="form-group">
                        <label for="id">Nama Siswa <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <select id="id" name="id" class="form-control" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>" <?php echo e(old('id') == $item->id ? 'selected' : ''); ?>>
                                        <?php echo e($item->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <i class="fa-solid fa-user-graduate input-icon"></i>
                        </div>
                    </div>

                    <!-- Petugas -->
                    <div class="form-group">
                        <label for="idpetugas">Nama Petugas <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <select id="idpetugas" name="idpetugas" class="form-control" required>
                                <option value="">-- Pilih Petugas --</option>
                                <?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->idpetugas); ?>" <?php echo e(old('idpetugas') == $item->idpetugas ? 'selected' : ''); ?>>
                                        <?php echo e($item->namapetugas); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <i class="fa-solid fa-user-tie input-icon"></i>
                        </div>
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="form-group">
                        <label for="waktu_pinjam">Tanggal Pinjam <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <input 
                                type="datetime-local" 
                                id="waktu_pinjam" 
                                name="waktu_pinjam" 
                                class="form-control" 
                                value="<?php echo e(old('waktu_pinjam', date('Y-m-d\TH:i'))); ?>"
                                required
                            >
                            <i class="fa-solid fa-calendar-days input-icon"></i>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 10px;"></i>
                        Simpan Peminjaman
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Add smooth animations
        const inputs = document.querySelectorAll('.form-control');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Add ripple effect to button
        const button = document.querySelector('.btn-submit');
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                position: absolute;
                background: rgba(255, 255, 255, 0.5);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple-animation 0.6s ease-out;
                pointer-events: none;
            `;
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });

        // CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/pinjam/tambah.blade.php ENDPATH**/ ?>
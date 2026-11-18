<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đăng nhập Quản trị · TVN Perfume</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&subset=vietnamese&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --luxury-black: #121212;
            --luxury-dark: #1c1917;
            --luxury-cream: #faf8f5;
            --luxury-sand: #f4ede4;
            --luxury-gold: #c5a880;
            --luxury-gold-dark: #9f7e38;
            --luxury-gold-light: #dfcaa7;
            --luxury-border: #e8e4de;
            --luxury-text: #1d1b18;
            --luxury-muted: #6e6a65;
            --font-sans: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-serif: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            color: var(--luxury-text);
            background: linear-gradient(135deg, #faf8f5 0%, #f4ede4 50%, #eae2d6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 24px 16px;
        }

        .luxury-login-box {
            width: 100%;
            max-width: 440px;
        }

        .luxury-brand-logo {
            font-family: var(--font-serif);
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--luxury-black);
            text-transform: uppercase;
            text-decoration: none;
            display: inline-block;
            line-height: 1.1;
        }

        .luxury-brand-logo span {
            color: var(--luxury-gold-dark);
            font-weight: 400;
            font-style: italic;
            font-size: 1.65rem;
            margin-left: 0.25rem;
        }

        .luxury-login-card {
            background: #ffffff;
            border: 1px solid var(--luxury-border);
            border-top: 4px solid var(--luxury-gold-dark);
            box-shadow: 0 16px 40px rgba(28, 25, 23, 0.08);
            padding: 2.4rem 2.2rem;
            border-radius: 4px;
        }

        .luxury-admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--luxury-gold-dark);
            font-weight: 600;
            background: rgba(159, 126, 56, 0.09);
            padding: 0.3rem 0.85rem;
            border-radius: 20px;
            margin-bottom: 0.75rem;
        }

        .luxury-login-title {
            font-family: var(--font-serif);
            font-size: 1.65rem;
            font-weight: 600;
            color: var(--luxury-black);
            margin-bottom: 0.3rem;
            letter-spacing: 0.02em;
        }

        .luxury-login-subtitle {
            font-size: 0.82rem;
            color: var(--luxury-muted);
            margin-bottom: 1.6rem;
            line-height: 1.5;
        }

        .form-label-luxury {
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--luxury-text);
            margin-bottom: 0.45rem;
            display: block;
        }

        .input-group-luxury {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .input-icon-luxury {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--luxury-gold-dark);
            font-size: 1rem;
            z-index: 3;
            pointer-events: none;
        }

        .form-control-luxury {
            border: 1px solid var(--luxury-border);
            border-radius: 3px;
            padding: 0.78rem 2.5rem 0.78rem 2.7rem;
            font-size: 0.88rem;
            background: #fcfcfc;
            color: var(--luxury-text);
            transition: all 0.25s ease;
            width: 100%;
        }

        .form-control-luxury:focus {
            border-color: var(--luxury-gold-dark);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(159, 126, 56, 0.15);
            outline: none;
        }

        .password-toggle-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--luxury-muted);
            cursor: pointer;
            z-index: 4;
            padding: 6px 10px;
            font-size: 1rem;
            transition: color 0.2s ease;
            line-height: 1;
        }

        .password-toggle-btn:hover {
            color: var(--luxury-black);
        }

        .btn-luxury-login {
            background-color: var(--luxury-black);
            color: #ffffff;
            border: 1px solid var(--luxury-black);
            padding: 0.85rem 1.5rem;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-radius: 3px;
            transition: all 0.25s ease;
            cursor: pointer;
            width: 100%;
            margin-top: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-luxury-login:hover {
            background-color: var(--luxury-gold-dark);
            border-color: var(--luxury-gold-dark);
            color: #ffffff;
            box-shadow: 0 6px 18px rgba(159, 126, 56, 0.3);
            transform: translateY(-1px);
        }

        .btn-luxury-login:active {
            transform: translateY(0);
        }

        .luxury-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            color: var(--luxury-muted);
            text-decoration: none;
            transition: color 0.2s ease;
            font-weight: 500;
            margin-top: 1.5rem;
        }

        .luxury-back-link:hover {
            color: var(--luxury-gold-dark);
        }

        .luxury-footer-note {
            font-size: 0.74rem;
            color: var(--luxury-muted);
            letter-spacing: 0.04em;
            margin-top: 1.8rem;
        }
    </style>
</head>

<body>
    <div class="luxury-login-box text-center">
        <!-- Logo -->
        <div class="mb-3">
            <span class="luxury-brand-logo">
                TVN<span>Perfume</span>
            </span>
        </div>

        <!-- Login Card -->
        <div class="luxury-login-card text-start">
            <div class="text-center">
                <span class="luxury-admin-badge">
                    <i class="bi bi-shield-lock-fill"></i> Hệ Thống Quản Trị
                </span>
                <h1 class="luxury-login-title">Đăng Nhập Quản Trị</h1>
                <p class="luxury-login-subtitle">Vui lòng nhập thông tin xác thực để truy cập bảng điều khiển</p>
            </div>

            <?php if (isset($tb)): ?>
                <div class="alert alert-danger py-2 px-3 small border-0 rounded-1 text-center mb-3" style="background:#fee2e2;color:#991b1b">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo htmlspecialchars($tb, ENT_QUOTES, "UTF-8"); ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="post">
                <input type="hidden" name="action" value="xldangnhap">

                <!-- Email Field -->
                <div class="input-group-luxury">
                    <label class="form-label-luxury" for="txtemail">Tài khoản Email</label>
                    <div style="position:relative;">
                        <i class="bi bi-envelope input-icon-luxury"></i>
                        <input class="form-control-luxury"
                            id="txtemail"
                            type="email"
                            name="txtemail"
                            required
                            placeholder="Nhập email quản trị (vd: admin@nuochoa.com)"
                            autocomplete="username"
                            value="<?php echo htmlspecialchars($_POST["txtemail"] ?? "", ENT_QUOTES, "UTF-8"); ?>" />
                    </div>
                </div>

                <!-- Password Field -->
                <div class="input-group-luxury">
                    <label class="form-label-luxury" for="txtmatkhau">Mật khẩu</label>
                    <div style="position:relative;">
                        <i class="bi bi-lock input-icon-luxury"></i>
                        <input class="form-control-luxury"
                            id="txtmatkhau"
                            type="password"
                            name="txtmatkhau"
                            required
                            placeholder="Nhập mật khẩu quản trị"
                            autocomplete="current-password" />
                        <button type="button" class="password-toggle-btn" onclick="togglePassword()" aria-label="Hiện/ẩn mật khẩu">
                            <i id="togglePasswordIcon" class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-luxury-login">
                    <i class="bi bi-box-arrow-in-right"></i> Đăng nhập hệ thống
                </button>
            </form>
        </div>

        <div class="luxury-footer-note">
            TVN Perfume Management System &copy; <?php echo date("Y"); ?> · Niche Perfumery
        </div>
    </div>

    <script>
        function togglePassword() {
            const passInput = document.getElementById("txtmatkhau");
            const toggleIcon = document.getElementById("togglePasswordIcon");
            if (passInput.type === "password") {
                passInput.type = "text";
                toggleIcon.classList.remove("bi-eye");
                toggleIcon.classList.add("bi-eye-slash");
            } else {
                passInput.type = "password";
                toggleIcon.classList.remove("bi-eye-slash");
                toggleIcon.classList.add("bi-eye");
            }
        }
    </script>
</body>

</html>

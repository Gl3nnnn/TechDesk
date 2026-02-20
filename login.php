<?php
require_once 'config.php';
require_once 'security_headers.php';
require_once 'session.php';
require_once 'validation.php';
require_once 'db.php';

// Initialize security features
enforce_https();
set_security_headers();

init_secure_session();

// Check if user is already logged in
if (is_logged_in()) {
    header("Location: " . (has_role('admin') ? 'admin_dashboard.php' : 'view_tickets.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate email format
    $email_validation = validate_form_input($email, 'email');
    if (!$email_validation['valid']) {
        $error = $email_validation['error'];
    } else {
        $email = $email_validation['value'];

        // Check login attempts
        $attempt_check = check_login_attempts($email);
        if (!$attempt_check['allowed']) {
            $error = "Too many failed login attempts. Please wait " . ceil($attempt_check['wait_time'] / 60) . " minutes.";
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, username, password, role, status FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    if ($user['status'] != 'active') {
                        $error = "Your account is inactive. Please contact the admin.";
                    } else {
                        // Successful login - reset attempts and set session
                        reset_login_attempts($email);

                        // Regenerate session ID for security
                        session_regenerate_id(true);

                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['login_time'] = time();

                        // Log successful login (you might want to implement audit logging)
                        error_log("User {$user['username']} logged in from {$_SERVER['REMOTE_ADDR']}");

                        header("Location: " . ($user['role'] == 'admin' || $user['role'] == 'top_admin' ? 'admin_dashboard.php' : 'view_tickets.php'));
                        exit;
                    }
                } else {
                    $error = "Invalid email or password.";
                }
            } catch (PDOException $e) {
                error_log("Login database error: " . $e->getMessage());
                $error = "Login failed. Please try again later.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background: radial-gradient(1200px 800px at 70% -20%, rgba(255,255,255,0.25), rgba(255,255,255,0) 60%),
                        linear-gradient(180deg, #003b73 0%, #0455A1 45%, #0571bf 100%);
            font-family: "Poppins", sans-serif;
            color: #eaf6ff;
            perspective: 1000px;
        }
        /* Navbar Style */
        .soft-navbar {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-size: 1.3rem;
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 0.3px;
        }
        .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 6px;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
        }
        .nav-link:hover {
            background: rgba(161, 196, 253, 0.25);
            color: #0d6efd !important;
        }
        .login-btn {
            background: transparent;
            border: 1px solid #a1c4fd;
            color: #4a4a4a;
            font-weight: 500;
            padding: 6px 14px;
            transition: all 0.2s ease-in-out;
        }
        .login-btn:hover {
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            border-color: transparent;
            color: #333;
        }
        .register-btn {
            background: linear-gradient(120deg, #a1c4fd, #c2e9fb);
            border: none;
            color: #333;
            font-weight: 500;
            padding: 6px 14px;
            transition: all 0.2s ease-in-out;
        }
        .register-btn:hover {
            background: linear-gradient(120deg, #c2e9fb, #a1c4fd);
        }
        .logout-btn {
            background: transparent;
            border: 1px solid #ffb3b3;
            color: #d9534f;
            font-weight: 500;
            padding: 6px 14px;
            transition: all 0.2s ease-in-out;
        }
        .logout-btn:hover {
            background: #ffe5e5;
            border-color: transparent;
            color: #b52b27;
        }
        /* Card styling adjustments */
        .login-card {
            margin-top: 80px;
        }
        /* Parallax waves */
        .ocean {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .wave {
            position: absolute;
            left: -25%;
            width: 150%;
            height: 220px;
            background-repeat: repeat-x;
            background-size: 1200px 220px;
            opacity: 0.55;
            animation: drift 16s linear infinite;
            bottom: -20px;
            filter: drop-shadow(0 -4px 6px rgba(0,0,0,0.15));
        }
        .wave.wave2 { bottom: 20px; opacity: 0.45; animation-duration: 22s; }
        .wave.wave3 { bottom: 60px; opacity: 0.35; animation-duration: 28s; }
        @keyframes drift { from { transform: translateX(0); } to { transform: translateX(-1200px); } }
        /* SVG wave image (encoded) */
        .wave { background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%23047cc0" d="M0 140c60 0 140-40 240-40s180 40 300 40 220-40 320-40 180 40 340 40v80H0z"/></svg>'); }
        .wave.wave2 { background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%230463a6" d="M0 150c80 0 160-50 260-50s200 50 320 50 220-50 320-50 160 50 300 50v70H0z"/></svg>'); }
        .wave.wave3 { background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%23034e8a" d="M0 160c70 0 150-35 260-35s220 35 340 35 200-35 320-35 160 35 280 35v60H0z"/></svg>'); }
        /* Floating bubbles */
        .bubbles { position: absolute; inset: 0; pointer-events: none; }
        .bubble { position: absolute; bottom: -60px; width: 10px; height: 10px; background: rgba(255,255,255,0.45); border-radius: 50%; filter: blur(0.5px); animation: rise 10s linear infinite; }
        @keyframes rise { to { transform: translateY(-120vh) scale(1.4); opacity: 0; } }
        .login-card {
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 2rem 2.5rem;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
            transition: box-shadow 0.3s ease;
            border: 1px solid rgba(255,255,255,0.9);
            margin-top: 80px;
        }
        .login-card:hover {
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.45);
        }
        .login-card h2 { font-weight: 900; text-align: center; margin-bottom: 1.5rem; color: #0b2a3f; }
        label { color: #0b2a3f; font-weight: 700; }
        .form-control { background-color: rgba(255,255,255,0.96); border: 1px solid rgba(255,255,255,0.98); border-radius: 12px; padding: 12px 14px; transition: all 0.2s ease-in-out; color: #0b2a3f; font-weight: 500; }
        .form-control::placeholder{ color:#6b7c8f; }
        .form-control:focus { border-color: #ffffff; box-shadow: 0 0 0 4px rgba(127,211,255,0.35); }
        .btn-primary { background: linear-gradient(135deg, #00c9ff, #00f0ff); border: none; color: #00324f; font-weight: 800; border-radius: 12px; width: 100%; transition: all 0.3s ease; box-shadow: 0 12px 24px rgba(0,0,0,0.35); }
        .btn-primary:hover { background: linear-gradient(135deg, #00f0ff, #4dd6ff); transform: translateY(-1px); box-shadow: 0 16px 34px rgba(0,0,0,0.45); }
        .alert {
            text-align: center;
            border-radius: 10px;
        }
        .footer-text {
            margin-top: 1rem;
            text-align: center;
            font-size: 0.9rem;
        }
        .text-link {
            color: #9fe8ff;
            text-decoration: none;
        }
        .text-link:hover {
            text-decoration: underline;
        }
        .helm {
            position: absolute; top: 30px; left: 40px; font-size: 28px; opacity: .9; filter: drop-shadow(0 2px 6px rgba(0,0,0,.4));
        }
    </style>
</head>
<body>
    <div class="helm">🛟</div>
    <div class="ocean" aria-hidden="true">
        <div class="wave"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
        <div class="bubbles" id="bubbles"></div>
    </div>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg soft-navbar fixed-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><img src="image/3.png" alt="Logo" style="width: 30px; height: 30px; margin-right: 8px;">Helpdesk</a>
        <button class="navbar-toggler shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav align-items-center">
            <?php if (isset($_SESSION['user_id'])): ?>
              <?php if ($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="user_management.php">Users</a></li>
              <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="view_tickets.php">My Tickets</a></li>
              <?php endif; ?>
              <li class="nav-item">
                <a class="btn logout-btn ms-2 rounded-3" href="logout.php">Logout</a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a class="btn login-btn rounded-3" href="login.php">Login</a>
              </li>
              <li class="nav-item ms-2">
                <a class="btn register-btn rounded-3" href="register.php">Register</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
    
    <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="login-card shadow" id="card">
        <h2>Helpdesk Login</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Login</button>
        </form>

        <p class="footer-text">
            Don't have an account? <a href="register.php" class="text-link">Register here</a>
        </p>
    </div>
    </div>

    <script>
        // Bubbles only (tilt removed for clarity)
        const cont = document.getElementById('bubbles');
        for (let i = 0; i < 24; i++) {
            const b = document.createElement('span'); b.className = 'bubble';
            const size = 6 + Math.random() * 14; b.style.width = b.style.height = size + 'px';
            b.style.left = Math.random() * 100 + 'vw';
            b.style.animationDuration = 8 + Math.random() * 8 + 's';
            b.style.animationDelay = Math.random() * 6 + 's';
            b.style.opacity = 0.25 + Math.random() * 0.5;
            cont.appendChild(b);
        }
    </script>
    <script src="chat.js"></script>
    <!-- Include Chat Widget -->
    <?php include 'chat_widget.php'; ?>
</body>
</html>

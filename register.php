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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate inputs
    $username_validation = validate_form_input($username, 'username');
    $email_validation = validate_form_input($email, 'email');
    $password_validation = validate_form_input($password, 'password');

    if (!$username_validation['valid']) {
        $error = $username_validation['error'];
    } elseif (!$email_validation['valid']) {
        $error = $email_validation['error'];
    } elseif (!$password_validation['valid']) {
        $error = $password_validation['error'];
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $username = $username_validation['value'];
        $email = $email_validation['value'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        try {
            $stmt->execute([$username, $email, $hashed_password, 'user']);
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $error = "Registration failed. This email might already be used.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Helpdesk</title>
    <link rel="icon" href="image/favicon.png" type="image/png"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; margin: 0; overflow-x: hidden; background: radial-gradient(1200px 800px at 70% -20%, rgba(255,255,255,0.25), rgba(255,255,255,0) 60%), linear-gradient(180deg, #003b73 0%, #0455A1 45%, #0571bf 100%); font-family: "Poppins", sans-serif; color: #eaf6ff; }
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
        .ocean { position: absolute; inset: 0; overflow: hidden; pointer-events:none; }
        .wave { position: absolute; left:-25%; width:150%; height:220px; background-repeat:repeat-x; background-size:1200px 220px; opacity:.55; animation: drift 16s linear infinite; bottom:-20px; filter: drop-shadow(0 -4px 6px rgba(0,0,0,.15)); }
        .wave.wave2 { bottom:20px; opacity:.45; animation-duration:22s; }
        .wave.wave3 { bottom:60px; opacity:.35; animation-duration:28s; }
        @keyframes drift { from { transform: translateX(0);} to { transform: translateX(-1200px);} }
        .wave { background-image:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%23047cc0" d="M0 140c60 0 140-40 240-40s180 40 300 40 220-40 320-40 180 40 340 40v80H0z"/></svg>'); }
        .wave.wave2 { background-image:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%230463a6" d="M0 150c80 0 160-50 260-50s200 50 320 50 220-50 320-50 160 50 300 50v70H0z"/></svg>'); }
        .wave.wave3 { background-image:url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 220"><path fill="%23034e8a" d="M0 160c70 0 150-35 260-35s220 35 340 35 200-35 320-35 160 35 280 35v60H0z"/></svg>'); }
        .register-card { background: rgba(255,255,255,0.78); backdrop-filter: blur(14px); border-radius: 20px; padding: 2rem 2.5rem; width: 100%; max-width: 520px; box-shadow: 0 30px 70px rgba(0,0,0,.35); transition: box-shadow .3s ease; border:1px solid rgba(255,255,255,.9); margin-top: 80px; }
        .register-card:hover { box-shadow: 0 32px 90px rgba(0,0,0,.5); }
        .register-card h2 { font-weight: 900; text-align:center; margin-bottom:1.5rem; color:#0b2a3f; }
        label { color:#0b2a3f; font-weight:700; }
        .form-control { background-color: rgba(255,255,255,0.96); border:1px solid rgba(255,255,255,0.98); border-radius:12px; padding:12px 14px; transition: all .2s ease-in-out; color:#0b2a3f; font-weight:500; }
        .form-control::placeholder{ color:#6b7c8f; }
        .form-control:focus { border-color:#ffffff; box-shadow:0 0 0 4px rgba(127,211,255,.35); }
        .btn-primary { background: linear-gradient(135deg,#00c9ff,#00f0ff); border:none; color:#00324f; font-weight:800; border-radius:12px; width:100%; transition: all .3s ease; box-shadow:0 12px 24px rgba(0,0,0,.35); }
        .btn-primary:hover { background: linear-gradient(135deg,#00f0ff,#4dd6ff); transform: translateY(-1px); box-shadow:0 16px 34px rgba(0,0,0,.45); }
        .alert { text-align:center; border-radius:10px; }
        .footer-text { margin-top:1rem; text-align:center; font-size:.9rem; }
        .text-link { color:#9fe8ff; text-decoration:none; }
        .text-link:hover { text-decoration: underline; }
        .helm { position: fixed; top: 18px; left: 24px; font-size: 28px; opacity: .9; filter: drop-shadow(0 2px 6px rgba(0,0,0,.4)); z-index: 2; }
    </style>
</head>
<body>
    <div class="helm">🛟</div>
    <div class="ocean" aria-hidden="true">
        <div class="wave"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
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
    <div class="register-card shadow">
        <h2>Create Account</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <small class="form-text text-muted"><?php echo get_password_requirements(); ?></small>
            </div>
            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Register</button>
        </form>

        <p class="footer-text">
            Already have an account? <a href="login.php" class="text-link">Login here</a>
        </p>
    </div>
    </div>

    <script src="chat.js"></script>
    <!-- Include Chat Widget -->
    <?php include 'chat_widget.php'; ?>
</body>
</html>

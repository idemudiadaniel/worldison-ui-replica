<?php


if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../inc/csrf.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>LMS Login</title>

  <!-- Favicon -->
  <link href="assets/img/favicon.png" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Vendor CSS (Worldison Academy Template) -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Template Main CSS -->
  <link href="assets/css/style.css" rel="stylesheet">

<style>
/*--------------------------------------------------------------
# Login Page
--------------------------------------------------------------*/

html,
body {
    min-height: 100%;
}

body.auth {
    min-height: 100vh;
    margin: 0;
    padding: 30px 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    background:
        linear-gradient(
            rgba(0, 0, 0, 0.5),
            rgba(0, 0, 0, 0.5)
        ),
        url("assets/img/about-2.jpg") center center / cover no-repeat;

    background-color: #222;
}


/*--------------------------------------------------------------
# Login Card
--------------------------------------------------------------*/

.login-card {
    width: 100%;
    max-width: 430px;

    padding: 40px;

    background: #fff;
    border-radius: 12px;

    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);

    box-sizing: border-box;
}


/*--------------------------------------------------------------
# Icon
--------------------------------------------------------------*/

.login-card .icon-box {
    width: 65px;
    height: 65px;

    margin: 0 auto 20px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #198754;
    color: #fff;
}

.login-card .icon-box svg {
    width: 30px;
    height: 30px;
}


/*--------------------------------------------------------------
# Heading
--------------------------------------------------------------*/

.login-card h2 {
    margin: 0 0 8px;

    text-align: center;

    font-size: 28px;
    font-weight: 700;
}

.login-card > p {
    text-align: center;
}


/*--------------------------------------------------------------
# Form
--------------------------------------------------------------*/

.login-card form {
    width: 100%;
}

.login-card label {
    display: block;

    margin-top: 18px;
    margin-bottom: 7px;

    font-size: 14px;
    font-weight: 600;
}

.login-card input {
    width: 100%;
    height: 48px;

    padding: 10px 14px;

    box-sizing: border-box;

    border: 1px solid #ddd;
    border-radius: 6px;

    font-size: 15px;

    outline: none;
}

.login-card input:focus {
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
}


/*--------------------------------------------------------------
# Login Button
--------------------------------------------------------------*/

.login-card button {
    width: 100%;
    min-height: 48px;

    margin-top: 25px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    border: 0;
    border-radius: 6px;

    background: #198754;
    color: #fff;

    font-size: 15px;
    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;
}

.login-card button:hover {
    background: #157347;
}

.login-card button svg {
    width: 18px;
    height: 18px;
}


/*--------------------------------------------------------------
# Register
--------------------------------------------------------------*/

.login-card > p:last-child {
    margin: 25px 0 0;

    font-size: 14px;
}

.login-card a {
    color: #198754;
    font-weight: 600;
    text-decoration: none;
}


/*--------------------------------------------------------------
# Tablet
--------------------------------------------------------------*/

@media (max-width: 576px) {

    body.auth {
        padding: 20px 15px;
    }

    .login-card {
        max-width: 100%;
        padding: 30px 24px;
        border-radius: 10px;
    }

    .login-card h2 {
        font-size: 24px;
    }

}


/*--------------------------------------------------------------
# Small Mobile
--------------------------------------------------------------*/

@media (max-width: 375px) {

    body.auth {
        padding: 15px 10px;
    }

    .login-card {
        padding: 25px 18px;
    }

    .login-card h2 {
        font-size: 22px;
    }

    .login-card .icon-box {
        width: 55px;
        height: 55px;
    }

    .login-card input,
    .login-card button {
        height: 46px;
    }

}

body.auth {
    font-family: "Inter", sans-serif;
    background: radial-gradient(ellipse at top, #26354d 0%, #111827 70%);
}

.login-card {
    max-width: 460px;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 24px 70px rgba(0, 0, 0, .28);
}

.login-card .brand-logo {
    display: block;
    width: 76px;
    height: 76px;
    margin: 0 auto 18px;
    object-fit: contain;
}

.login-card h2 {
    font-family: "Plus Jakarta Sans", sans-serif;
    color: #172033;
}

.login-card .icon-box {
    background: #e8f5ec;
    color: #198754;
}

.login-card input:focus {
    border-color: #198754;
    box-shadow: 0 0 0 3px rgba(25, 135, 84, .14);
}

.login-card button {
    border-radius: 8px;
    background: #198754;
}

.login-card button:hover {
    background: #157347;
}

.login-card a {
    color: #198754;
}
</style>


</head>

<body class="auth">
  <div class="login-card" data-aos="zoom-in">
    <a href="/" aria-label="Worldison home"><img class="brand-logo" src="assets/img/logo.png" alt="Worldison Academy"></a>
    <div class="icon-box">
      <i data-lucide="log-in"></i>
    </div>
    <h2>Welcome Back</h2>
    <p class="text-muted mb-3">Login to continue learning</p>

    <form action="inc/login_process.php" method="POST">
      <input type="hidden" name="action" value="login">
      <?php echo csrf_input(); ?>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter your password" required>

      <button type="submit"><i data-lucide="arrow-right"></i> Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Register</a></p>
  </div>
  <!-- Vendor JS -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script> AOS.init(); </script>
  <script> lucide.createIcons(); </script>
</body>
</html>

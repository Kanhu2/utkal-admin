<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  if (
    $username === 'UtkalAdmin2026#' &&
    $password === 'UtkalAdmin2026#'
  ) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = "Utkal Admin";

    header('Location: project-consultancy.php');
    exit;
  } else {
    $error = 'Invalid username or password.';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Utkal Admin — Login</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      overflow: hidden;
      background: #031c52;
    }

    .main-wrapper {
      height: 100vh;
      position: relative;
      display: flex;
      align-items: center;
      overflow: hidden;
      padding: 20px 40px;
    }

    .main-wrapper::before {
      content: "";
      position: absolute;
      inset: 0;

      background: linear-gradient(90deg, rgba(2, 22, 71, 0.92) 0%, rgb(4 33 97 / 46%) 35%, rgb(4 33 97 / 32%) 65%, rgb(4 33 97 / 53%) 100%), url(image/login-bg.png);

      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;

      z-index: -2;
    }

    .main-wrapper::after {
      content: "";
      position: absolute;
      inset: 0;
      backdrop-filter: blur(1px);
      z-index: -1;
    }

    .login-inner-container {
      width: 100%;
      height: 100%;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 40px;
    }

    .login-left-section {
      flex: 1;
      max-width: 58%;
      height: 100%;
    }

    .login-right-section {
      flex: 1;
      max-width: 42%;
      display: flex;
      justify-content: flex-end;
    }

    .content-section {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 40px;
    }

    .brand img {
      height: 90px;
      object-fit: contain;
    }

    .brand-text h2 {
      font-size: 28px;
      font-weight: 700;
      color: #fff;
      line-height: 1;
      margin-bottom: 2px;
    }

    .brand-text p {
      color: rgba(255, 255, 255, 0.82);
      font-size: 14px;
      font-weight: 500;
      margin: 0;
    }

    .hero-title {
      font-size: 52px;
      line-height: 0.98;
      font-weight: 800;
      color: #fff;
      letter-spacing: -2px;
      margin-bottom: 20px;
    }

    .hero-description {
      max-width: 430px;
      color: rgba(255, 255, 255, 0.88);
      font-size: 16px;
      line-height: 1.5;
      font-weight: 500;
      margin-bottom: 26px;
    }

    .stats-wrapper {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 35px;
    }

    .stat-card {
      width: 180px;
      min-height: 180px;
      border-radius: 20px;
      padding: 20px 18px;
      background: linear-gradient(180deg,
          rgba(10, 42, 120, 0.78),
          rgba(5, 28, 86, 0.86));
      border: 1px solid rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(12px);
    }

    .stat-icon {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #1563ff;

      display: flex;
      align-items: center;
      justify-content: center;

      color: #fff;
      font-size: 18px;

      margin-bottom: 18px;
    }

    .stat-card h3 {
      color: #fff;
      font-size: 38px;
      line-height: 1;
      font-weight: 800;
      margin-bottom: 6px;
      letter-spacing: -1px;
    }

    .stat-card h5 {
      color: #fff;
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .stat-card p {
      color: rgba(255, 255, 255, 0.80);
      font-size: 13px;
      line-height: 1.6;
      margin: 0;
    }

    .secure-box {
      display: flex;
      align-items: flex-start;
      gap: 15px;
    }

    .secure-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .secure-icon img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .secure-text h4 {
      color: #fff;
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .secure-text p {
      color: rgba(255, 255, 255, 0.82);
      font-size: 12px;
      margin: 0;
    }

    .login-card {
      width: 100%;
      max-width: 490px;
      background: #fff;
      border-radius: 28px;
      padding: 25px 30px;
      margin-left: auto;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18),
        0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .login-card h1 {
      font-size: 32px;
      font-weight: 800;
      color: #071c58;
      letter-spacing: -1px;
      margin-bottom: 5px;
    }

    .subtitle {
      color: #7c86a7;
      font-size: 16px;
      font-weight: 500;
      margin-bottom: 20px;
    }

    .form-label {
      color: #2b3b66;
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .input-group {
      height: 52px;
      border-radius: 12px;
      overflow: hidden;
      border: 2px solid #edf0f7;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      background: #fff;
    }

    .input-group-text {
      background: #fff;
      border: none;
      padding-left: 20px;
      padding-right: 12px;
      color: #9aa4bf;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
    }

    .form-control,
    .form-select {
      border: none !important;
      box-shadow: none !important;
      font-size: 16px;
      font-weight: 600;
      color: #21345d;
      flex: 1;
      height: 100%;
      background: transparent;
      padding: 0 15px 0 0;
      outline: none;
      width: 100%;
    }

    .form-select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%239aa4bf' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px 12px;
      padding-right: 40px;
      cursor: pointer;
    }

    .form-select option {
      color: #2b3b66;
      background-color: #fff;
      font-weight: 500;
      font-size: 15px;
      padding: 12px;
    }

    .form-control::placeholder {
      color: #9ea8c3;
    }

    .password-eye {
      border: none;
      padding-right: 22px;
      color: #9aa4bf;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      background: transparent;
    }

    .login-error {
      padding: 12px 14px;
      margin-bottom: 14px;
      border-radius: 10px;
      background: #fff1f2;
      border: 1px solid #fecdd3;
      color: #be123c;
      font-size: 14px;
      font-weight: 700;
      line-height: 1.45;
    }

    .options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
    }

    .form-check {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .form-check-input {
      width: 16px;
      height: 16px;
      cursor: pointer;
      accent-color: #0058ff;
    }

    .form-check-label {
      color: #3a4b70;
      font-size: 16px;
      font-weight: 600;
    }

    .forgot {
      color: #2454ff;
      font-size: 16px;
      font-weight: 700;
      text-decoration: none;
    }

    .login-btn {

      width: 100%;
      height: 52px;

      border: none;
      border-radius: 12px;

      background:
        linear-gradient(90deg,
          #0058ff,
          #0b47ff,
          #003eff);

      color: #fff;

      font-size: 16px;
      font-weight: 700;

      transition: 0.3s;

      margin-bottom: 20px;
    }

    .login-btn:hover {
      transform: translateY(-2px);
    }

    .login-btn:disabled {
      cursor: not-allowed;
      opacity: 0.7;
      transform: none;
    }

    .login-btn i {
      margin-left: 10px;
    }

    .footer-text {

      border-top: 1px solid #eef2f7;

      padding-top: 15px;

      text-align: center;

      color: #9aa3bb;

      font-size: 13px;
      line-height: 1.7;
      font-weight: 600;
    }

    /* Hide Edge/IE password reveal button */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
      display: none;
    }

    /* Hide Edge built-in password eye */
    input::-webkit-credentials-auto-fill-button,
    input::-webkit-contacts-auto-fill-button {
      visibility: hidden;
      display: none !important;
      pointer-events: none;
    }

    @media(max-width:992px) {

      body {
        overflow-y: auto;
      }

      .main-wrapper {
        padding: 40px 22px;
        height: auto;
        min-height: 100vh;
      }

      .login-inner-container {
        flex-direction: column;
        height: auto;
      }

      .login-left-section,
      .login-right-section {
        max-width: 100%;
        width: 100%;
      }

      .login-right-section {
        justify-content: center;
      }

      .content-section {
        height: auto;
        display: block;
        text-align: center;
      }

      .brand {
        justify-content: center;
        margin-bottom: 55px;
      }

      .hero-title {
        font-size: 44px;
      }

      .hero-description {
        margin-left: auto;
        margin-right: auto;
      }

      .stats-wrapper {
        justify-content: center;
      }

      .secure-box {
        justify-content: center;
      }

      .login-card {
        margin: 55px auto 0;
        max-width: 640px;
      }
    }

    @media(max-width:768px) {

      .main-wrapper {
        padding: 35px 18px;
      }

      .brand {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        margin-bottom: 40px;
      }

      .brand img {
        height: 70px;
      }

      .brand-text h2 {
        font-size: 24px;
      }

      .hero-title {
        font-size: 38px;
        line-height: 1.05;
        letter-spacing: -1px;
        margin-bottom: 20px;
      }

      .hero-description {
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 30px;
      }

      .stats-wrapper {
        gap: 12px;
      }

      .stat-card {
        width: 48%;
        min-height: auto;
        padding: 18px 15px;
      }

      .stat-card h3 {
        font-size: 32px;
      }

      .stat-card h5 {
        font-size: 14px;
      }

      .secure-box {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .login-card {
        padding: 25px 20px;
        border-radius: 24px;
      }

      .login-card h1 {
        font-size: 28px;
      }

      .subtitle {
        font-size: 15px;
      }

      .input-group {
        height: 48px;
      }

      .login-btn {
        height: 48px;
        font-size: 16px;
      }

    }

    @media(max-width:576px) {

      .main-wrapper {
        padding: 28px 14px;
      }

      .hero-title {
        font-size: 32px;
      }

      .hero-description {
        font-size: 14px;
      }

      .stats-wrapper {
        flex-direction: column;
        align-items: center;
      }

      .stat-card {
        width: 100%;
        max-width: 320px;
      }

      .login-card {
        padding: 20px 15px;
        border-radius: 20px;
      }

      .login-card h1 {
        font-size: 24px;
        letter-spacing: 0px;
      }

      .subtitle {
        font-size: 14px;
        line-height: 1.6;
      }

      .form-label {
        font-size: 14px;
      }

      .input-group {
        height: 44px;
        border-radius: 10px;
      }

      .form-control,
      .form-select {
        font-size: 14px;
      }

      .options {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .login-btn {
        height: 44px;
        font-size: 15px;
        border-radius: 10px;
      }

      .footer-text {
        font-size: 13px;
      }

    }
  </style>
</head>

<body>
  <div class="main-wrapper">
    <div class="login-inner-container">

      <div class="login-left-section">
        <div class="content-section">
          <div class="brand">
            <img src="image/logo-uu.png" alt="Logo">
            <div class="brand-text">
              <h2>Utkal Admin</h2>
              <p>Utkal University • Administration Portal</p>
            </div>
          </div>

          <div class="other-content">
            <h1 class="hero-title">Monitor. Manage.<br>Stay Informed.</h1>
            <p class="hero-description">A unified admin platform for tracking department-wise website activity, content
              freshness, alerts, and performance across the entire university digital ecosystem.</p>

            <div class="stats-wrapper">
              <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <h3>65+</h3>
                <h5>Departments</h5>
                <p>Connected across the university</p>
              </div>
              <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-chart-line"></i></div>
                <h3>1,248</h3>
                <h5>Updates</h5>
                <p>Website and content updates tracked</p>
              </div>
              <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                <h3>94%</h3>
                <h5>Activity</h5>
                <p>Average performance across departments</p>
              </div>
            </div>

            <div class="secure-box">
              <div class="secure-icon"><img src="image/security.png" alt="Security"></div>
              <div class="secure-text">
                <h4>Secure. Reliable. Always Accessible.</h4>
                <p>Your trusted platform for efficient university administration.</p>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="login-right-section">
        <div class="login-card">
          <h1>Welcome back 👋</h1>
          <p class="subtitle">Login to your admin account to continue.</p>

          <?php if (!empty($error)): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
          <?php endif; ?><br>

          <form method="post">
            <label class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
              <input type="password" name="password" class="form-control" placeholder="••••••••••" required>
              <button type="button" class="password-eye"><i class="fa-regular fa-eye"></i></button>
            </div>

            <div class="options">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="rememberMe" checked>
                <label class="form-check-label" for="rememberMe">Remember me</label>
              </div>
              <!-- <a href="#" class="forgot">Forgot password?</a> -->
            </div>

            <button type="submit" name="login" class="login-btn">Login to Dashboard <i
                class="fa-solid fa-arrow-right"></i></button>
          </form>

          <div class="footer-text">© 2026 Utkal University • All rights reserved.<br>Authorized access only.
            Unauthorized use is prohibited.</div>
        </div>
      </div>

    </div>
  </div>

  <!-- Font Awesome (icons) loaded via CSS import in style.css -->
  <script>
    const eyeBtn = document.querySelector('.password-eye');
    const passwordInput = document.querySelector('input[name="password"]');
    const eyeIcon = eyeBtn.querySelector('i');

    eyeBtn.addEventListener('click', function() {
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      }
    });
  </script>
</body>

</html>
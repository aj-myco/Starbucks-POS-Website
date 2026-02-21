<?php
session_start();
require_once __DIR__ . '/config/config.php';

 if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection not initialized.");
}


$error = "";
$success = "";

// If redirected with success message
if (isset($_GET['success'])) {
  $success = htmlspecialchars($_GET['success']);
}

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = trim($_POST['role'] ?? '');

    if ($username === "" || $password === "" || $role === "") {
        $error = "All fields are required!";
    } else {
        $sql = "SELECT * FROM users WHERE username = ? AND role = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if ($password === $user['password']) { // ⚠️ Use password_hash in production
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                if ($user['role'] === 'cashier') {
                    header("Location: cashier/cashier_dashboard.php");
                } elseif ($user['role'] === 'inventory') {
                    header("Location: inventory_dashboard.php");
                } elseif ($user['role'] === 'manager') {
                    header("Location: manager/manager_dashboard.php");
                }
                exit;
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found or role mismatch!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Starbucks</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-image: url('assets/sb_BG.png');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Inter', sans-serif;
    }

    .login-card {
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      border-radius: 1rem;
      padding: 2rem;
      max-width: 400px;
      width: 90%;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
      position: relative;
      z-index: 10;
    }

    .logo-circle {
      width: 100px;
      height: 100px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .logo-img {
      width: 80px;
    }

    .alert {
      padding: 0.75rem;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
      text-align: center;
      font-weight: 500;
      animation: fadeOut 0.5s ease 2.5s forwards;
    }

    .alert-error { background-color: #f87171; color: white; }
    .alert-success { background-color: #22c55e; color: white; }

    @keyframes fadeOut {
      to { opacity: 0; transform: translateY(-10px); visibility: hidden; }
    }

    .toggle-password {
      cursor: pointer;
      position: absolute;
      right: 1rem;
      top: 0.75rem;
      color: #4b5563;
    }

    /* Loading Overlay */
    .loading-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 50;
      display: none;
    }

    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid #fff;
      border-top: 5px solid #22c55e;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <!-- LOADING OVERLAY -->
  <div id="loadingOverlay" class="loading-overlay">
    <div class="spinner"></div>
  </div>

  <div class="login-card">
    <div class="logo-circle">
      <img src="assets/starbucks__hyrule__logo_by_lammypepsi_dk8js1p.png" alt="Starbucks Logo" class="logo-img">
    </div>

    <h2 class="text-center text-2xl font-semibold text-green-800 mb-4">Starbucks  </h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-3" onsubmit="showLoader()">
      <input type="text" name="username" placeholder="Username" required 
             class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-green-600 focus:outline-none">

      <div class="relative">
        <input type="password" name="password" id="password" placeholder="Password" required 
               class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-green-600 focus:outline-none">
        <span class="toggle-password" onclick="togglePassword()">👁</span>
      </div>

      <select name="role" required
              class="w-full p-2 border border-gray-300 rounded focus:ring-2 focus:ring-green-600 focus:outline-none">
        <option value="">Select Role</option>
        <option value="cashier">Cashier</option>
        <option value="manager">Manager</option>
      </select>

      <div class="flex justify-between items-center text-sm text-gray-600">
        <label class="flex items-center gap-1">
          <input type="checkbox" name="remember" class="rounded"> Remember Me
        </label>
        <a href="forgot_password.php" class="text-green-700 hover:underline">Forgot Password?</a>
      </div>

      <button type="submit" 
              class="w-full bg-green-700 hover:bg-green-800 text-white py-2 rounded transition">
        Login
      </button>
    </form>
  </div>

  <script>
    function togglePassword() {
      const passField = document.getElementById("password");
      passField.type = passField.type === "password" ? "text" : "password";
    }

    // Auto-hide alerts after 3s
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(el => el.style.display = 'none');
    }, 3000);

    // Show loading overlay on login submit
    function showLoader() {
      document.getElementById('loadingOverlay').style.display = 'flex';
    }
  </script>
</body>
</html>

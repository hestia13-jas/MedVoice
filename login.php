<?php
session_start();
require 'db_connect.php';

// Function to get real IP (works behind proxies)
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}

// Function to get location from IP
function getLocation($ip) {
    $ip = urlencode($ip);
    $location = ['city'=>'Unknown','region'=>'Unknown','country'=>'Unknown'];
    $url = "http://ip-api.com/json/$ip";
    $response = @file_get_contents($url);
    if($response){
        $data = json_decode($response, true);
        if($data && $data['status']==='success'){
            $location['city'] = $data['city'];
            $location['region'] = $data['regionName'];
            $location['country'] = $data['country'];
        }
    }
    return $location;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $ip = getUserIP();
    $device = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $location = getLocation($ip);
    $location_str = $location['city'] . ', ' . $location['region'] . ', ' . $location['country'];

    $response = ['status' => 'error', 'message' => 'Invalid Email or Password'];

    $stmt = $conn->prepare("SELECT id, first_name, last_name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $first_name, $last_name, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // ✅ Successful login
            $role = strtolower(trim($role));
            $_SESSION['user_id'] = $id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['role'] = $role;

            $status = "Success";

            $redirect = ($role === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
        } else {
            // ❌ Wrong password
            $status = "Failed";
            $id = NULL;
        }
    } else {
        // ❌ Email not found
        $status = "Failed";
        $id = NULL;
    }

    // Log into login_logs
    $log_stmt = $conn->prepare("
        INSERT INTO login_logs (user_id, email, role, ip_address, device, location, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $role_for_log = isset($role) ? $role : 'unknown';
    $log_stmt->bind_param("issssss", $id, $email, $role_for_log, $ip, $device, $location_str, $status);
    $log_stmt->execute();
    $log_stmt->close();

    // Only return success redirect if login was successful
    if ($status === 'Success') {
        $response = [
            'status' => 'success',
            'message' => 'Logged In Successfully! Redirecting...',
            'redirect' => $redirect
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login – MediVoice</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
  body { background: #fff; height: 100vh; width: 100vw; display: flex; overflow: hidden; }
  .left { flex: 1; background: linear-gradient(135deg, #0077cc, #0051c9); color: #fff; padding: 60px; display: flex; flex-direction: column; justify-content: center; position: relative; }
  .left::before, .left::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,0.1); }
  .left::before { width: 250px; height: 250px; bottom: -80px; left: -80px; }
  .left::after { width: 180px; height: 180px; top: 80px; right: -60px; }
  .left h1 { font-size: 2.5rem; margin-bottom: 10px; text-transform: uppercase; }
  .left h2 { font-size: 1.3rem; margin-bottom: 25px; text-transform: uppercase; }
  .left p { font-size: 1rem; line-height: 1.7; max-width: 450px; }
  .right { flex: 1.2; background: #fff; padding: 60px 80px; position: relative; overflow-y: auto; }
  .back-btn { position: absolute; top: 20px; right: 40px; background: none; border: none; color: #0077cc; font-weight: 600; cursor: pointer; font-size: 0.95rem; }
  .logo-area { display: flex; align-items: center; gap: 10px; margin-bottom: 25px; }
  .logo-area img { width: 45px; height: 45px; border-radius: 50%; }
  .logo-area h2 { font-size: 1.5rem; font-weight: 600; color: #0051c9; }
  h3 { font-size: 1.5rem; margin-bottom: 25px; color: #333; }
  form { width: 100%; max-width: 450px; }
  .form-group { margin-bottom: 18px; position: relative; }
  .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 10px; font-size: 1rem; transition: border 0.2s; text-transform: none; }
  .show-btn { position: absolute; top: 50%; right: 10px; transform: translateY(-50%); font-size: 0.8rem; color: #0077cc; cursor: pointer; font-weight: 600; }
  .forgot-password { text-align: right; margin-top: -10px; margin-bottom: 20px; }
  .forgot-password a { color: #0077cc; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
  .btn-primary { width: 100%; background: #0051c9; color: #fff; border: none; padding: 12px; border-radius: 10px; font-size: 1rem; cursor: pointer; margin-top: 10px; transition: background 0.3s; }
  .btn-primary:hover { background: #0041a5; }
  .signup-link { text-align: center; margin-top: 25px; font-size: 0.9rem; color: #666; }
  .signup-link a { color: #0077cc; font-weight: 600; text-decoration: none; margin-left: 5px; }
  .message { padding: 10px; border-radius: 8px; font-size: 0.9rem; margin-bottom: 15px; text-align: center; display: none; }
  .message.success { background: #e6f4ea; color: #2e7d32; }
  .message.error { background: #ffebeb; color: #c62828; }
  @media (max-width: 900px) { body { flex-direction: column; } .left, .right { width: 100%; flex: none; } .right { padding: 40px; } }
</style>
</head>
<body>

<div class="left">
  <h1>Welcome Back</h1>
  <h2>Login to MediVoice</h2>
  <p>Access your personal health assistant, track your progress, and manage your wellness smarter and easier.</p>
</div>

<div class="right">
  <button class="back-btn" onclick="window.location.href='home.php'">← HOME</button>

  <div class="logo-area">
    <img src="logo.png" alt="MediVoice Logo">
    <h2>MediVoice</h2>
  </div>

  <h3>Log In</h3>

  <form id="loginForm" novalidate>
    <div id="login-message" class="message"></div>

    <div class="form-group">
      <input type="email" id="email" placeholder="Email" required>
    </div>

    <div class="form-group">
      <input type="password" id="password" placeholder="Password" required>
      <span class="show-btn" onclick="togglePassword('password')">SHOW</span>
    </div>

    <div class="forgot-password">
      <a href="forgot_password.php">Forgot Password?</a>
    </div>

    <button class="btn-primary" type="submit">Login</button>

    <div class="signup-link">
      Don't have an account?<a href="signup.php">Sign Up</a>
    </div>
  </form>
</div>

<script>
function togglePassword(id) {
  const pw = document.getElementById(id);
  pw.type = pw.type === "password" ? "text" : "password";
}

document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const loginMsg = document.getElementById("login-message");

    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);

    try {
        const res = await fetch(window.location.href, { method: "POST", body: formData });
        const data = await res.json();

        console.log("Login response:", data); // debug

        loginMsg.style.display = "block";
        if (data.status === "success") {
            loginMsg.textContent = data.message;
            loginMsg.className = "message success";
            setTimeout(() => { window.location.href = data.redirect; }, 1200);
        } else {
            loginMsg.textContent = data.message;
            loginMsg.className = "message error";
        }
    } catch (err) {
        loginMsg.style.display = "block";
        loginMsg.textContent = "Something went wrong. Try again.";
        loginMsg.className = "message error";
        console.error(err);
    }
});
</script>

</body>
</html> 
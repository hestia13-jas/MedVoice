<?php
session_start();
require 'db_connect.php';
require 'sendMail.php';

$response = ['status' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $code = random_int(100000, 999999);

        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;
        $_SESSION['reset_expire'] = time() + (10 * 60); // 10 min

        if (sendRecoveryCode($email, $code)) {
            $response['status'] = 'success';
            $response['redirect'] = 'verify_code.php';
            $response['message'] = 'Verification code sent to your email! Redirecting...';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to send email. Please try again.';
        }

    } else {
        $response['status'] = 'error';
        $response['message'] = 'Email not found in our system.';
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
<title>Forgot Password – MediVoice</title>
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
  .btn-primary { width: 100%; background: #0051c9; color: #fff; border: none; padding: 12px; border-radius: 10px; font-size: 1rem; cursor: pointer; margin-top: 10px; transition: background 0.3s; }
  .btn-primary:hover { background: #0041a5; }
  .message { padding: 10px; border-radius: 8px; font-size: 0.9rem; margin-bottom: 15px; text-align: center; display: none; }
  .message.success { background: #e6f4ea; color: #2e7d32; }
  .message.error { background: #ffebeb; color: #c62828; }
  @media (max-width: 900px) { body { flex-direction: column; } .left, .right { width: 100%; flex: none; } .right { padding: 40px; } }
</style>
</head>
<body>

<div class="left">
  <h1>Reset Access</h1>
  <h2>MediVoice</h2>
  <p>Enter your registered email and we’ll send a verification code to reset your password securely.</p>
</div>

<div class="right">
  <button class="back-btn" onclick="window.location.href='login.php'">← LOGIN</button>

  <div class="logo-area">
    <img src="logo.png" alt="MediVoice Logo">
    <h2>MediVoice</h2>
  </div>

  <h3>Forgot Password?</h3>

  <form id="forgotForm" novalidate>
    <div id="forgot-message" class="message"></div>

    <div class="form-group">
      <input type="email" id="email" placeholder="Your email address" required>
    </div>

    <button class="btn-primary" type="submit">Send Verification Code</button>
  </form>
</div>

<script>
document.getElementById("forgotForm").addEventListener("submit", async function(e){
    e.preventDefault();
    const email = document.getElementById("email").value.trim();
    const msgDiv = document.getElementById("forgot-message");

    const formData = new FormData();
    formData.append('email', email);

    try {
        const res = await fetch(window.location.href, {method:"POST", body: formData});
        const data = await res.json();

        msgDiv.style.display = "block";
        msgDiv.textContent = data.message;
        msgDiv.className = "message " + data.status;

        if(data.status === "success"){
            setTimeout(()=>{window.location.href=data.redirect;},1200);
        }
    } catch(err){
        msgDiv.style.display = "block";
        msgDiv.textContent = "Something went wrong. Try again.";
        msgDiv.className = "message error";
        console.error(err);
    }
});
</script>
</body>
</html>

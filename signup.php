<?php
require 'db_connect.php'; // Connect to medihelp database

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = trim($_POST['first_name']);
  $last_name = trim($_POST['last_name']);
  $middle_name = trim($_POST['middle_name']);
  $birthday = $_POST['birthday'];
  $email = trim($_POST['email']);
  $contact = trim($_POST['contact'] ?? '');
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  $response = [];

  // Basic server-side validation
  if (!preg_match("/^[A-Za-z\s]+$/", $first_name) ||
      !preg_match("/^[A-Za-z\s]+$/", $last_name) ||
      ($middle_name !== "" && !preg_match("/^[A-Za-z\s]*$/", $middle_name))) {
    $response = ["status" => "error", "message" => "⚠️ Names can only contain letters."];
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response = ["status" => "error", "message" => "⚠️ Invalid email address."];
  } elseif (!empty($contact) && !preg_match("/^\d+$/", $contact)) {
    $response = ["status" => "error", "message" => "⚠️ Contact number can only contain digits."];
  } else {
    // Check if email already exists
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
      $response = ["status" => "error", "message" => "⚠️ Email already registered. Please log in."];
    } elseif ($password !== $confirm_password) {
      $response = ["status" => "error", "message" => "⚠️ Passwords do not match."];
    } else {
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, middle_name, birthday, email, contact, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("sssssss", $first_name, $last_name, $middle_name, $birthday, $email, $contact, $hashed_password);

      if ($stmt->execute()) {
        $response = ["status" => "success", "message" => "✅ Registered Successfully! Redirecting..."];
      } else {
        $response = ["status" => "error", "message" => "❌ Registration failed. Please try again."];
      }
      $stmt->close();
    }
    $check_email->close();
  }

  echo json_encode($response);
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up – MediVoice</title>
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
.form-group input {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 1rem;
  transition: border 0.2s;
  text-transform: uppercase;
}
#email, #password, #confirm_password { text-transform: none !important; }

.password-requirements { font-size: 0.85rem; margin-top: 5px; line-height: 1.5; }
.password-requirements li { list-style: none; margin: 2px 0; }

.invalid { color: #d93025; }
.valid { color: #2ecc71; }

.message { text-align: center; margin-top: 10px; font-weight: 600; display: none; }
.success { color: #2ecc71; }
.error { color: #d93025; }

.btn-primary { width: 100%; background: #0051c9; color: #fff; border: none; padding: 12px; border-radius: 10px; font-size: 1rem; cursor: pointer; margin-top: 10px; transition: background 0.3s; }
.btn-primary:hover { background: #0041a5; }

.signin-link { text-align: center; margin-top: 25px; font-size: 0.9rem; color: #666; }
.signin-link a { color: #0077cc; font-weight: 600; text-decoration: none; margin-left: 5px; }

input.invalid-input { border: 2px solid #d93025 !important; }
input.valid-input { border: 2px solid #2ecc71 !important; }

@media (max-width: 900px) { body { flex-direction: column; } .left, .right { width: 100%; flex: none; } .right { padding: 40px; } }
</style>
</head>
<body>

<div class="left">
  <h1>Join MediVoice</h1>
  <h2>Your Smart Health Companion</h2>
  <p>Create your MediVoice account and start managing your health intelligently with voice-powered features and real-time insights.</p>
</div>

<div class="right">
  <button class="back-btn" onclick="window.location.href='home.php'">← HOME</button>

  <div class="logo-area">
    <img src="logo.png" alt="MediVoice Logo">
    <h2>MediVoice</h2>
  </div>

  <h3>Create Account</h3>

  <form id="signupForm" method="POST">
    <div class="form-group"><input type="text" id="first_name" name="first_name" placeholder="First Name" required></div>
    <div class="form-group"><input type="text" id="last_name" name="last_name" placeholder="Last Name" required></div>
    <div class="form-group"><input type="text" id="middle_name" name="middle_name" placeholder="Middle Name (Optional)"></div>
    <div class="form-group"><input type="date" id="birthday" name="birthday" required></div>
    <div class="form-group"><input type="text" id="contact" name="contact" placeholder="Contact Number"></div>
    <div class="form-group"><input type="email" id="email" name="email" placeholder="Email" required></div>

    <div class="form-group">
      <input type="password" id="password" name="password" placeholder="Password" required>
      <ul class="password-requirements">
        <li id="length" class="invalid">At least 8 characters</li>
        <li id="uppercase" class="invalid">One uppercase letter</li>
        <li id="lowercase" class="invalid">One lowercase letter</li>
        <li id="number" class="invalid">One number</li>
        <li id="special" class="invalid">One special character</li>
      </ul>
    </div>

    <div class="form-group">
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
      <div id="matchMessage" class="password-requirements invalid"></div>
    </div>

    <button class="btn-primary" type="submit">Create Account</button>
    <div class="message" id="statusMessage"></div>
    <div class="signin-link">Already have an account?<a href="login.php">Log In</a></div>
  </form>
</div>

<script>
const password = document.getElementById("password");
const confirm = document.getElementById("confirm_password");
const form = document.getElementById("signupForm");
const statusMessage = document.getElementById("statusMessage");

const firstName = document.getElementById("first_name");
const lastName = document.getElementById("last_name");
const middleName = document.getElementById("middle_name");
const email = document.getElementById("email");
const contact = document.getElementById("contact");

// Password live validation
password.addEventListener("input", () => {
  const val = password.value;
  document.getElementById("length").className = val.length >= 8 ? "valid" : "invalid";
  document.getElementById("uppercase").className = /[A-Z]/.test(val) ? "valid" : "invalid";
  document.getElementById("lowercase").className = /[a-z]/.test(val) ? "valid" : "invalid";
  document.getElementById("number").className = /\d/.test(val) ? "valid" : "invalid";
  document.getElementById("special").className = /[\W_]/.test(val) ? "valid" : "invalid";
});

// Confirm password
confirm.addEventListener("input", () => {
  const matchMsg = document.getElementById("matchMessage");
  if (confirm.value === password.value && confirm.value !== "") {
    matchMsg.textContent = "Passwords match";
    matchMsg.className = "password-requirements valid";
  } else {
    matchMsg.textContent = "Passwords do not match";
    matchMsg.className = "password-requirements invalid";
  }
});

// Name fields validation & prevent invalid characters
[firstName, lastName, middleName].forEach(field => {
  field.addEventListener("input", () => {
    field.value = field.value.replace(/[^A-Za-z\s]/g, "");
    if (field.value.length === 0) {
      field.classList.add("invalid-input");
      field.classList.remove("valid-input");
    } else {
      field.classList.remove("invalid-input");
      field.classList.add("valid-input");
    }
  });
});

// Contact number validation
contact.addEventListener("input", () => {
  contact.value = contact.value.replace(/\D/g, "");
  if (contact.value.length === 0 && contact.hasAttribute("required")) {
    contact.classList.add("invalid-input");
    contact.classList.remove("valid-input");
  } else {
    contact.classList.remove("invalid-input");
    contact.classList.add("valid-input");
  }
});

// Email validation
email.addEventListener("input", () => {
  if (email.value.includes("@")) {
    email.classList.remove("invalid-input");
    email.classList.add("valid-input");
  } else {
    email.classList.add("invalid-input");
    email.classList.remove("valid-input");
  }
});

// AJAX form submit with final validation
form.addEventListener("submit", async (e) => {
  e.preventDefault();

  // Final validation
  if (!/^[A-Za-z\s]+$/.test(firstName.value) || !/^[A-Za-z\s]+$/.test(lastName.value)) {
    alert("⚠️ Names can only contain letters.");
    return false;
  }
  if (!email.value.includes("@")) {
    alert("⚠️ Please enter a valid email.");
    return false;
  }
  if (contact.value !== "" && /\D/.test(contact.value)) {
    alert("⚠️ Contact number can only contain digits.");
    return false;
  }

  const formData = new FormData(form);
  const res = await fetch("", { method: "POST", body: formData });
  const data = await res.json();

  statusMessage.style.display = "block";
  statusMessage.textContent = data.message;
  statusMessage.className = "message " + data.status;

  if (data.status === "success") {
    setTimeout(() => window.location.href = "login.php", 1200);
  }
});
</script>

</body>
</html>

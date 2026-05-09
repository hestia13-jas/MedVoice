<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Fetch user info
$stmt = $conn->prepare("SELECT first_name, last_name, email, password FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email, $hashed_password);
$stmt->fetch();
$stmt->close();

// Handle settings form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Update profile info
    if (isset($_POST['update_profile'])) {
        $first_name_new = trim($_POST['first_name']);
        $last_name_new = trim($_POST['last_name']);
        $email_new = trim($_POST['email']);

        if (empty($first_name_new) || empty($last_name_new) || empty($email_new)) {
            $error_msg = "All fields are required.";
        } elseif (!filter_var($email_new, FILTER_VALIDATE_EMAIL)) {
            $error_msg = "Invalid email format.";
        } else {
            $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=? WHERE id=?");
            $stmt->bind_param("sssi", $first_name_new, $last_name_new, $email_new, $user_id);
            if ($stmt->execute()) {
                $success_msg = "Profile updated successfully.";
                $first_name = $first_name_new;
                $last_name = $last_name_new;
                $email = $email_new;
            } else {
                $error_msg = "Failed to update profile.";
            }
            $stmt->close();
        }
    }

    // Change password
    if (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if (!password_verify($old_pass, $hashed_password)) {
            $error_msg = "Old password is incorrect.";
        } elseif ($new_pass !== $confirm_pass) {
            $error_msg = "New password and confirm password do not match.";
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W]).{8,}$/', $new_pass)) {
            $error_msg = "Password must be at least 8 characters with uppercase, lowercase, number, and special character.";
        } else {
            $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $new_hashed, $user_id);
            if ($stmt->execute()) {
                $success_msg = "Password changed successfully.";
            } else {
                $error_msg = "Failed to change password.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>MediVoice Settings</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body { background: #f4f6fc; display: flex; min-height: 100vh; overflow-x: hidden; transition: margin-left 0.3s ease; }
.sidebar { width:240px; background:linear-gradient(180deg,#3a8dff,#1c57b2); color:white; display:flex; flex-direction:column; padding-bottom:20px; transition:0.3s; }
.sidebar.collapsed { width:70px; }
.sidebar-header { padding:20px; font-size:1.2rem; font-weight:600; display:flex; align-items:center; justify-content:space-between; }
.sidebar-header img { width:40px; margin-right:10px; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.3); }
.toggle-btn { background:none; border:none; color:white; font-size:1.5rem; cursor:pointer; }
.menu { margin-top:15px; display:flex; flex-direction:column; gap:5px; }
.menu a { display:flex; align-items:center; padding:12px 20px; text-decoration:none; color:white; font-weight:500; border-radius:8px; transition:0.3s; }
.menu a:hover { background:rgba(255,255,255,0.15); }
.menu i { margin-right:12px; font-size:1.2rem; }

.main { flex: 1; padding: 30px; transition: margin-left 0.3s ease; }
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.search-bar input { padding: 10px 15px; border-radius: 25px; border: 1px solid #ccc; width: 300px; }
.profile { display: flex; align-items: center; gap: 10px; }
.profile img { width: 40px; border-radius: 50%; }

.file-list { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
.file-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
.file-row:last-child { border-bottom: none; }
.file-name { font-weight: 500; color: #333; }
.file-meta { font-size: 0.95rem; color: #555; }

input[type="text"], input[type="email"], input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 0.95rem;
}
button.save-btn {
    background: #0051c9;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    margin-top: 10px;
}
button.save-btn:hover { background: #003d99; }
.success { color: green; margin-bottom: 10px; }
.error { color: red; margin-bottom: 10px; }

/* Modal styles */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); justify-content:center; align-items:center; z-index:1000; }
.modal.open { display:flex; }
.modal-content { background:white; padding:20px; border-radius:10px; position:relative; }
.close-btn { position:absolute; top:10px; right:10px; background:none; border:none; font-size:1.5rem; cursor:pointer; }
</style>
</head>
<body>

<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div style="display: flex; align-items: center;">
      <img src="logobg.png" alt="Logo" />
      <span>MedVoice</span>
    </div>
    <button class="toggle-btn" id="toggle-btn">☰</button>
  </div>
  <div class="menu">
    <a href="user_dashboard.php"><i class='bx bx-grid-alt'></i><span>Dashboard</span></a>
    <a href="settings.php" class="active"><i class='bx bx-cog'></i><span>Settings</span></a>
    <a href="#" id="logout-link"><i class='bx bx-log-out'></i><span>Logout</span></a>
  </div>
</div>

<div class="modal" id="logoutModal" aria-hidden="true">
  <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="logoutTitle" style="max-width:400px; grid-template-columns:1fr;">
    <button class="close-btn" aria-label="Close modal" onclick="closeLogoutModal()">&times;</button>
    <h2 id="logoutTitle">Log Out?</h2>
    <p class="muted small">Are you sure you want to log out?</p>
    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
      <button onclick="confirmLogout()" style="background:#c90000;color:white;padding:8px 16px;border:none;border-radius:8px;cursor:pointer;">Yes</button>
      <button onclick="closeLogoutModal()" style="background:#ccc;color:#333;padding:8px 16px;border:none;border-radius:8px;cursor:pointer;">No</button>
    </div>
  </div>
</div>

<div class="main" id="main">
  <div class="topbar">
    <div class="profile">
      <img src="https://img.icons8.com/color/48/user-male-circle.png" alt="Profile" />
      <span><?php echo htmlspecialchars($first_name); ?></span>
    </div>
  </div>

  <div class="section-title">Settings</div>

  <?php if($success_msg) echo "<div class='success'>{$success_msg}</div>"; ?>
  <?php if($error_msg) echo "<div class='error'>{$error_msg}</div>"; ?>

  <!-- Profile Form -->
  <div class="file-list">
    <form method="POST">
      <input type="hidden" name="update_profile" value="1">
      <div class="file-row">
        <div class="file-name">First Name</div>
        <div class="file-meta"><input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required></div>
      </div>
      <div class="file-row">
        <div class="file-name">Last Name</div>
        <div class="file-meta"><input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required></div>
      </div>
      <div class="file-row">
        <div class="file-name">Email</div>
        <div class="file-meta"><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></div>
      </div>
      <button type="submit" class="save-btn">Save Profile</button>
    </form>
  </div>

  <!-- Change Password Form -->
  <div class="file-list">
    <form method="POST">
      <input type="hidden" name="change_password" value="1">
      <div class="file-row">
        <div class="file-name">Old Password</div>
        <div class="file-meta"><input type="password" name="old_password" required></div>
      </div>
      <div class="file-row">
        <div class="file-name">New Password</div>
        <div class="file-meta"><input type="password" name="new_password" required></div>
      </div>
      <div class="file-row">
        <div class="file-name">Confirm New Password</div>
        <div class="file-meta"><input type="password" name="confirm_password" required></div>
      </div>
      <small>Password must be at least 8 characters, include uppercase, lowercase, number, and special character.</small>
      <br>
      <button type="submit" class="save-btn">Change Password</button>
    </form>
  </div>
</div>

<script>
const toggleBtn = document.getElementById('toggle-btn');
const sidebar = document.getElementById('sidebar');
toggleBtn.addEventListener('click', () => sidebar.classList.toggle('collapsed'));

const logoutLink = document.getElementById('logout-link');
const logoutModal = document.getElementById('logoutModal');

logoutLink.addEventListener('click', function(e){
  e.preventDefault();
  openLogoutModal();
});

function openLogoutModal(){
  logoutModal.classList.add('open');
  logoutModal.setAttribute('aria-hidden','false');
}
function closeLogoutModal(){
  logoutModal.classList.remove('open');
  logoutModal.setAttribute('aria-hidden','true');
}
function confirmLogout(){
  window.location.href='logout.php';
}

// Fix modal showing automatically
document.addEventListener('DOMContentLoaded', ()=>{
  logoutModal.classList.remove('open');
});
window.addEventListener('keydown', (e)=>{ if(e.key==='Escape') closeLogoutModal(); });
</script>

</body>
</html>

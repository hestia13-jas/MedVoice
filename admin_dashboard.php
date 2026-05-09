<?php
session_start();
require 'db_connect.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ================= ADMIN ONLY ================= */
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];

/* ================= FETCH ADMIN INFO ================= */
$stmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email);
$stmt->fetch();
$stmt->close();

/* ================= TEMP PASSWORD ================= */
function generateTempPassword($length = 10) {
    return substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789'), 0, $length);
}

/* ================= HANDLE FORMS ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ---------- ADD USER ---------- */
    if ($_POST['action'] === 'add_user') {

        $first = trim($_POST['first_name']);
        $last  = trim($_POST['last_name']);
        $emailU = trim($_POST['email']);
        $role  = ($_POST['role'] === 'admin') ? 'admin' : 'user';

        $tempPass  = generateTempPassword();
        $hashedPwd = password_hash($tempPass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (first_name, last_name, email, role, password)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $first, $last, $emailU, $role, $hashedPwd);
        $stmt->execute();
        $stmt->close();

        /* ---------- SEND EMAIL ---------- */
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'medvoice.ph@gmail.com';
            $mail->Password   = 'wacu xzch yhft dgrk';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('medvoice.ph@gmail.com', 'MedVoice Team');
            $mail->addAddress($emailU, "$first $last");

            $mail->isHTML(true);
            $mail->Subject = '🎉 Welcome to MedVoice – Temporary Password';

            $mail->Body = "
                <h2>Welcome to MedVoice, $first! 🎉</h2>
                <p>Your account has been successfully created.</p>
                <p><strong>Temporary Password:</strong></p>
                <h3 style='background:#f4f6f9;padding:10px;border-radius:8px'>$tempPass</h3>
                <p>Please log in and change your password immediately.</p>
                <p>— MedVoice Team 💙</p>
            ";

            $mail->send();
        } catch (Exception $e) {}

        header("Location: admin_dashboard.php");
        exit;
    }

    /* ---------- ADD CONTACT ---------- */
    if ($_POST['action'] === 'add_contact') {
        $stmt = $conn->prepare("INSERT INTO emergency_contacts (location, contact) VALUES (?, ?)");
        $stmt->bind_param("ss", $_POST['location'], $_POST['contact']);
        $stmt->execute();
        $stmt->close();
        header("Location: admin_dashboard.php");
        exit;
    }

    /* ---------- ADD CLINIC ---------- */
    if ($_POST['action'] === 'add_clinic') {
        $stmt = $conn->prepare(
            "INSERT INTO clinics (clinic_name, type, location, barangay)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssss",
            $_POST['clinic_name'],
            $_POST['type'],
            $_POST['location'],
            $_POST['barangay']
        );
        $stmt->execute();
        $stmt->close();
        header("Location: admin_dashboard.php");
        exit;
    }
}

/* ================= FETCH USERS ================= */
$all_users = [];
$res = $conn->query("SELECT id, first_name, last_name, email, role, last_login FROM users ORDER BY id DESC");
while ($row = $res->fetch_assoc()) $all_users[] = $row;

$roles = ['all', 'admin', 'user'];

/* ================= FETCH CONTACTS ================= */
$contacts = [];
$contact_locations = ['all'];
$res = $conn->query("SELECT * FROM emergency_contacts ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    $contacts[] = $row;
    if (!in_array($row['location'], $contact_locations)) {
        $contact_locations[] = $row['location'];
    }
}

/* ================= FETCH CLINICS ================= */
$clinics = [];
$clinic_locations = ['all'];
$res = $conn->query("SELECT * FROM clinics ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    $clinics[] = $row;
    if (!in_array($row['location'], $clinic_locations)) {
        $clinic_locations[] = $row['location'];
    }
}

/* ================= FETCH LOGIN LOGS ================= */
$login_logs = [];
$res = $conn->query("
    SELECT ll.*, u.first_name, u.last_name, u.email
    FROM login_logs ll
    LEFT JOIN users u ON ll.user_id = u.id
    ORDER BY ll.login_time DESC
");

while ($row = $res->fetch_assoc()) {
    $login_logs[] = $row;
}

// --- Device Info Parser ---
function getDeviceInfo($userAgent) {
    $os = "Unknown OS";
    $browser = "Unknown Browser";
    $deviceType = "Desktop";

    // Detect OS & Device Type
    if (preg_match('/windows nt 10/i', $userAgent)) {
        $os = "Windows 10";
    } elseif (preg_match('/windows nt 11/i', $userAgent)) {
        $os = "Windows 11";
    } elseif (preg_match('/windows/i', $userAgent)) {
        $os = "Windows";
    } elseif (preg_match('/android/i', $userAgent)) {
        $os = "Android";
        $deviceType = "Mobile";
    } elseif (preg_match('/iphone/i', $userAgent)) {
        $os = "iPhone";
        $deviceType = "Mobile";
    } elseif (preg_match('/ipad/i', $userAgent)) {
        $os = "iPad";
        $deviceType = "Tablet";
    } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
        $os = "Mac OS";
    } elseif (preg_match('/linux/i', $userAgent)) {
        $os = "Linux";
    }

    // Detect Browser
    if (preg_match('/edg/i', $userAgent)) {
        $browser = "Microsoft Edge";
    } elseif (preg_match('/chrome/i', $userAgent)) {
        $browser = "Google Chrome";
    } elseif (preg_match('/firefox/i', $userAgent)) {
        $browser = "Mozilla Firefox";
    } elseif (preg_match('/safari/i', $userAgent) && !preg_match('/chrome/i', $userAgent)) {
        $browser = "Safari";
    } elseif (preg_match('/opera|opr/i', $userAgent)) {
        $browser = "Opera";
    }

    return "$deviceType - $os ($browser)";
}

// --- IP Location Lookup ---
function getLocationFromIP($ip) {
    $data = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}"), true);
    return ($data && $data['status'] === 'success')
        ? $data['city'].", ".$data['regionName']." (".$data['country'].")"
        : "Unknown";
}

// --- Archive Log ---
if(isset($_GET['archive'])){
    $id = intval($_GET['archive']);
    mysqli_query($conn, "UPDATE login_logs SET archived = 1 WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit;
}

// --- Restore Log ---
if(isset($_GET['restore'])){
    $id = intval($_GET['restore']);
    mysqli_query($conn, "UPDATE login_logs SET archived = 0 WHERE id = $id");
    header("Location: admin_dashboard.php?view=archived");
    exit;
}

// --- Select Logs ---
$viewArchived = isset($_GET['view']) && $_GET['view'] === 'archived';

if($viewArchived){
    $login_logs = mysqli_query($conn, "SELECT * FROM login_logs WHERE archived = 1 ORDER BY login_time DESC");
}else{
    $login_logs = mysqli_query($conn, "SELECT * FROM login_logs WHERE archived = 0 ORDER BY login_time DESC");
}

// --- Current User Agent & IP ---
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
$device = getDeviceInfo($userAgent);

$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$location = getLocationFromIP($ip);

// You can now save $device, $ip, and $location into your login_logs table when recording a login


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | MediHelp</title>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ---------------- BASE STYLES ---------------- */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{display:flex;min-height:100vh;background:#f4f6f9;}
.sidebar{width:250px;background:#1c57b2;color:#fff;display:flex;flex-direction:column;position:fixed;height:100vh;transition:width .3s;}
.sidebar.collapsed{width:80px;}
.sidebar .logo{display:flex;align-items:center;padding:20px;gap:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sidebar .logo img{width:40px;height:40px;object-fit:contain;}
.sidebar a{padding:15px 20px;color:#fff;text-decoration:none;display:flex;align-items:center;gap:15px;transition:.2s;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sidebar a i{width:20px;text-align:center;}
.sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,0.15);}
.sidebar .bottom-links{margin-top:auto;display:flex;flex-direction:column;}
.main{margin-left:250px;padding:20px;flex:1;overflow-y:auto;transition:margin-left .3s;}
.sidebar.collapsed ~ .main{margin-left:80px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.08);margin-top:20px;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #eee;}
th{background:#1c57b2;color:#fff;}
tr:hover{background:#f9f9f9;}
.btn{padding:6px 12px;border:none;border-radius:6px;color:#fff;cursor:pointer;margin-right:5px;}
.btn.archive{background:#ff9800;}
.btn.add{background:#3a8dff;}
.search-bar{margin-bottom:10px;padding:8px;width:250px;border-radius:6px;border:1px solid #ccc;}
.filter-btn{background:#1c57b2;border:none;color:#fff;padding:8px 10px;border-radius:6px;margin-left:5px;cursor:pointer;}
.filter-dropdown{display:none;position:absolute;background:#fff;color:#000;padding:10px;border-radius:6px;box-shadow:0 4px 12px rgba(0,0,0,0.1);z-index:100;}
.filter-dropdown div{padding:5px;cursor:pointer;}
.filter-dropdown div:hover{background:#f0f0f0;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:200;}
.modal-content{background:#fff;padding:30px;border-radius:12px;width:400px;position:relative;}
.modal-content h2{margin-top:0;}
.modal-content button.close-btn{position:absolute;top:10px;right:10px;background:#ff4d4d;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;}
.modal-content input, .modal-content select{width:100%;padding:10px;margin:6px 0 12px 0;border-radius:6px;border:1px solid #ccc;}
.sidebar-toggle{cursor:pointer;padding:15px;text-align:center;}
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
  display: none; /* hidden by default */
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal.open {
  display: flex; /* show modal when open */
}

.modal-content {
  background: #fff;
  border-radius: 10px;
  padding: 30px;
  max-width: 400px;
  width: 90%;
  text-align: center;
  box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}


.table-container {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.search-bar {
    width: 100%;
    padding: 10px 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

#loginLogsTable {
    width: 100%;
    border-collapse: collapse;
}

#loginLogsTable th, #loginLogsTable td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

#loginLogsTable thead {
    background: #f4f6f9;
}

#loginLogsTable tr:hover {
    background: #f9fafc;
}

.status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status.success {
    background: #e6f7ee;
    color: #1b8a3e;
}

.status.failed {
    background: #fdecea;
    color: #c0392b;
}

.device-badge {
    background: #eef2ff;
    color: #3f51b5;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.btn {
    padding: 8px 15px;
    text-decoration: none;
    background: #3f51b5;
    color: white;
    border-radius: 6px;
    margin-right: 5px;
}

.archive-btn {
    background: #6c757d;
}

.action-btn {
    padding: 5px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
}

.action-btn.archive {
    background: #ff9800;
    color: white;
}

.action-btn.restore {
    background: #4caf50;
    color: white;
}
</style>
</head>
<body>

<div class="sidebar" id="sidebar">
<div class="logo"><img src="logo.png" alt="Logo"><span>MedVoice</span></div>
<a href="#" class="nav-link active" data-target="users">
<i class="fas fa-users"></i><span>Users</span>
</a>

<a href="#" class="nav-link" data-target="contacts">
<i class="fas fa-phone"></i><span>Emergency Contacts</span>
</a>

<a href="#" class="nav-link" data-target="clinics">
<i class="fas fa-clinic-medical"></i><span>Clinics</span>
</a>

<!-- ✅ NEW LOGIN MONITORING MENU -->
<a href="#" class="nav-link" data-target="loginLogs">
<i class="fas fa-shield-alt"></i><span>Login Monitoring</span>
</a>

<div class="bottom-links">
<a href="#" onclick="openSettingsModal()"><i class="fas fa-cog"></i><span>Settings</span></a>
<a href="#" onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
<div class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>
</div>
</div>

<div class="main">
<h1>Welcome, <?php echo htmlspecialchars($first_name); ?></h1>
<BR>

<!-- Users Section -->
<div class="data-section" id="users">
  <h2>Users & Admins</h2>

  <!-- Search & Filter -->
  <input type="text" id="searchInput" class="search-bar" placeholder="Search by name or email...">
  <button class="filter-btn" onclick="toggleUserFilter(event)"><i class="fas fa-filter"></i></button>
  <div class="filter-dropdown" id="userFilterDropdown">
    <?php foreach($roles as $r): ?>
      <div onclick="filterUsers('<?php echo $r; ?>')"><?php echo ucfirst($r); ?></div>
    <?php endforeach; ?>
  </div>

  <!-- Add User Button -->
  <button class="btn add" onclick="openAddUserModal()">+ Add User</button>

  <!-- ================= ACTIVE USERS ================= -->
  <h3 style="margin-top:20px;">Active Users</h3>
  <table id="usersTable">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
    <?php
      // Fetch active users (Step 1)
      $all_users = $conn->query("SELECT * FROM users WHERE archived = 0 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
      foreach($all_users as $u):
    ?>
      <tr data-role="<?php echo $u['role']; ?>">
        <td><?php echo $u['id']; ?></td>
        <td><?php echo $u['first_name'].' '.$u['last_name']; ?></td>
        <td><?php echo $u['email']; ?></td>
        <td><?php echo ucfirst($u['role']); ?></td>
        <td>
<button class="btn archive" onclick="archiveUser(<?php echo $u['id']; ?>)">Archive</button>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <!-- ================= ARCHIVED USERS ================= -->
  <h3 style="margin-top:30px;">Archived Users</h3>
  <table id="archivedUsersTable">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr>
    <?php
      // Fetch archived users (Step 2)
      $archived_users = $conn->query("SELECT * FROM users WHERE archived = 1 ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
      foreach($archived_users as $u):
    ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo $u['first_name'].' '.$u['last_name']; ?></td>
        <td><?php echo $u['email']; ?></td>
        <td><?php echo ucfirst($u['role']); ?></td>
        <td>
          <button class="btn restore" onclick="unarchiveUser(<?php echo $u['id']; ?>)">Unarchive</button>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ================= JS FOR ARCHIVE/UNARCHIVE ================= -->
<!-- Archive Confirmation Modal -->
<div class="modal" id="archiveModal">
  <div class="modal-content">
    <h2 style="color:#ff4d4d;">Confirm Archive</h2>
    <p>Are you sure you want to archive this user?</p>
    <div style="display:flex; justify-content:center; gap:10px;">
      <button class="btn cancel-btn" data-modal="archiveModal" style="background:#ccc;color:#333;">Cancel</button>
      <button class="btn confirm-btn" data-action="archive" style="background:#ff9800;">Archive</button>
    </div>
  </div>
</div>

<!-- Unarchive Confirmation Modal -->
<div class="modal" id="unarchiveModal">
  <div class="modal-content">
    <h2 style="color:#1a9c6e;">Confirm Unarchive</h2>
    <p>Are you sure you want to unarchive this user?</p>
    <div style="display:flex; justify-content:center; gap:10px;">
      <button class="btn cancel-btn" data-modal="unarchiveModal" style="background:#ccc;color:#333;">Cancel</button>
      <button class="btn confirm-btn" data-action="unarchive" style="background:#3a8dff;">Unarchive</button>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  let selectedUserId = null;

  // Open Archive Modal
  window.archiveUser = function(id){
    selectedUserId = id;
    document.getElementById("archiveModal").classList.add("open");
  };

  // Open Unarchive Modal
  window.unarchiveUser = function(id){
    selectedUserId = id;
    document.getElementById("unarchiveModal").classList.add("open");
  };

  // Confirm buttons
  document.querySelectorAll(".confirm-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      if(!selectedUserId) return;
      const action = btn.getAttribute("data-action");
      const url = action === "archive" ? "archive_user.php" : "unarchive_user.php";

      fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + selectedUserId
      }).then(() => location.reload());
    });
  });

  // Cancel buttons
  document.querySelectorAll(".cancel-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const modalId = btn.getAttribute("data-modal");
      document.getElementById(modalId).classList.remove("open");
      selectedUserId = null;
    });
  });

  // Close modal when clicking outside content
  document.querySelectorAll(".modal").forEach(modal => {
    modal.addEventListener("click", e => {
      if(e.target === modal){
        modal.classList.remove("open");
        selectedUserId = null;
      }
    });
  });

  // Close modal on Escape
  document.addEventListener("keydown", e => {
    if(e.key === "Escape"){
      document.querySelectorAll(".modal").forEach(m => m.classList.remove("open"));
      selectedUserId = null;
    }
  });
});
</script>


<!-- Emergency Contacts Section -->
<div class="data-section" id="contacts" style="display:none;">
<h2>Emergency Contacts</h2>
<input type="text" id="searchContact" class="search-bar" placeholder="Search contacts...">
<button class="filter-btn" onclick="toggleContactFilter(event)"><i class="fas fa-filter"></i></button>
<div class="filter-dropdown" id="contactFilterDropdown">
<?php foreach($contact_locations as $loc): ?>
<div onclick="filterContacts('<?php echo $loc; ?>')"><?php echo $loc; ?></div>
<?php endforeach; ?>
</div>
<button class="btn add" onclick="openAddContactModal()">+ Add Contact</button>
<table id="contactsTable">
<tr><th>ID</th><th>Location</th><th>Phone</th><th>Actions</th></tr>
<?php foreach($contacts as $c): ?>
<tr data-location="<?php echo $c['location']; ?>">
<td><?php echo $c['id']; ?></td>
<td><?php echo $c['location']; ?></td>
<td><?php echo $c['contact']; ?></td>
<td><button class="btn archive" onclick="alert('Archive contact ID <?php echo $c['id']; ?>')">Archive</button></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<br>
<br>
<br>

<!-- Login Monitoring Section -->
<div class="data-section" id="loginLogs">

    <h2>Login Monitoring</h2>
    <br>
    <div style="margin-bottom:15px;">
        <a href="admin_dashboard.php" class="btn">Active Logs</a>
        <a href="admin_dashboard.php?view=archived" class="btn archive-btn">Archived Logs</a>
    </div>

    <input type="text" id="searchLogin" class="search-bar" placeholder="Search login logs...">

    <div class="table-container">
        <table id="loginLogsTable">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($log = mysqli_fetch_assoc($login_logs)): ?>
                <tr>
                    <!-- Full Name: First + Middle + Last -->
                    <td>
                        <?= htmlspecialchars(
                            trim(($log['first_name'] ?? 'Unknown').' '.
                                 ($log['middle_name'] ?? '').' '.
                                 ($log['last_name'] ?? ''))
                        ); ?>
                    </td>

                    <!-- Email -->
                    <td><?= htmlspecialchars($log['email'] ?? 'N/A'); ?></td>

                    <!-- Status -->
                    <td>
                        <?php if(strtolower($log['status']) === 'success'): ?>
                            <span class="status success">✔ Success</span>
                        <?php else: ?>
                            <span class="status failed">✖ Failed</span>
                        <?php endif; ?>
                    </td>

                    <!-- Date & Time -->
                    <td><?= date("M d, Y", strtotime($log['login_time'])); ?></td>
                    <td><?= date("h:i A", strtotime($log['login_time'])); ?></td>

                    <!-- Actions -->
                    <td>
                        <?php if(!$viewArchived): ?>
                            <a href="?archive=<?= $log['id']; ?>" class="action-btn archive">Archive</a>
                        <?php else: ?>
                            <a href="?restore=<?= $log['id']; ?>" class="action-btn restore">Restore</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchLogin').addEventListener('keyup', function(){
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#loginLogsTable tbody tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>


<!-- Clinics Section -->
<div class="data-section" id="clinics" style="display:none;">
<h2>Clinics</h2>
<input type="text" id="searchClinic" class="search-bar" placeholder="Search clinics...">
<button class="filter-btn" onclick="toggleClinicFilter(event)"><i class="fas fa-filter"></i></button>
<div class="filter-dropdown" id="clinicFilterDropdown">
<?php foreach($clinic_locations as $loc): ?>
<div onclick="filterClinics('<?php echo $loc; ?>')"><?php echo $loc; ?></div>
<?php endforeach; ?>
</div>
<button class="btn add" onclick="openAddClinicModal()">+ Add Clinic</button>
<table id="clinicsTable">
<tr><th>ID</th><th>Name</th><th>Type</th><th>Location</th><th>Actions</th></tr>
<?php foreach($clinics as $cl): ?>
<tr data-location="<?php echo $cl['location'].' / '.$cl['barangay']; ?>">
<td><?php echo $cl['id']; ?></td>
<td><?php echo $cl['clinic_name']; ?></td>
<td><?php echo $cl['type']; ?></td>
<td><?php echo $cl['location'].' / '.$cl['barangay']; ?></td>
<td><button class="btn archive" onclick="alert('Archive clinic ID <?php echo $cl['id']; ?>')">Archive</button></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<!-- Modals: Settings & Logout -->
<div class="modal" id="settingsModal">
<div class="modal-content">
<h2>Settings</h2>
<button class="close-btn" onclick="closeSettingsModal()">×</button>
<form id="settingsForm">
<label>First Name</label><input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required>
<label>Last Name</label><input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required>
<label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
<label>Old Password</label><input type="password" name="old_pass">
<label>New Password</label><input type="password" name="new_pass" placeholder="Min 8 chars, 1 uppercase, 1 number">
<label>Confirm Password</label><input type="password" name="confirm_pass">
<button type="submit" class="btn add">Update</button>
</form>
</div>
</div>

<div class="modal" id="logoutModal">
<div class="modal-content">
<h2>Confirm Logout</h2>
<button class="close-btn" onclick="closeLogoutModal()">×</button>
<p>Are you sure you want to logout?</p>
<button class="btn add" onclick="logoutUser()">Logout</button>
<button class="btn archive" onclick="closeLogoutModal()">Cancel</button>
</div>
</div>
<!-- ADD USER MODAL -->
<div class="modal" id="addUserModal">
<div class="modal-content">
<h2>Add User</h2>
<button class="close-btn" onclick="closeAddUserModal()">×</button>
<form method="POST">
<input type="hidden" name="action" value="add_user">
<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>
<input type="email" name="email" placeholder="Email" required>
<select name="role" required>
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<p style="font-size:12px;color:#666">Temporary password will be emailed</p>
<button class="btn add" type="submit">Create User</button>
</form>
</div>
</div>

<!-- ADD CONTACT MODAL -->
<div class="modal" id="addContactModal">
<div class="modal-content">
<h2>Add Emergency Contact</h2>
<button class="close-btn" onclick="closeAddContactModal()">×</button>
<form method="POST">
<input type="hidden" name="action" value="add_contact">
<input type="text" name="location" placeholder="Location" required>
<input type="text" name="contact" placeholder="Phone Number" required>
<button class="btn add" type="submit">Save</button>
</form>
</div>
</div>

<!-- ADD CLINIC MODAL -->
<div class="modal" id="addClinicModal">
<div class="modal-content">
<h2>Add Clinic</h2>
<button class="close-btn" onclick="closeAddClinicModal()">×</button>
<form method="POST">
<input type="hidden" name="action" value="add_clinic">
<input type="text" name="clinic_name" placeholder="Clinic Name" required>
<input type="text" name="type" placeholder="Type" required>
<input type="text" name="location" placeholder="Location" required>
<input type="text" name="barangay" placeholder="Barangay" required>
<button class="btn add" type="submit">Save</button>
</form>
</div>
</div>

<script>
// Sidebar toggle
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('collapsed');}

// Navigation links
const links=document.querySelectorAll('.nav-link');
const sections=document.querySelectorAll('.data-section');
links.forEach(link=>{link.addEventListener('click',e=>{
 e.preventDefault();
 links.forEach(l=>l.classList.remove('active'));
 link.classList.add('active');
 const target=link.dataset.target;
 sections.forEach(s=>s.style.display='none');
 document.getElementById(target).style.display='block';
});});

// Search
function filterTable(inputId, tableId){
 const input=document.getElementById(inputId).value.toLowerCase();
 const rows=document.getElementById(tableId).rows;
 for(let i=1;i<rows.length;i++){
  let row=rows[i],text=row.textContent.toLowerCase();
  rows[i].style.display=text.includes(input)?'':'none';
 }
}
document.getElementById('searchInput').addEventListener('input',()=>filterTable('searchInput','usersTable'));
document.getElementById('searchContact').addEventListener('input',()=>filterTable('searchContact','contactsTable'));
document.getElementById('searchClinic').addEventListener('input',()=>filterTable('searchClinic','clinicsTable'));

// Filter dropdowns
function toggleUserFilter(e){document.getElementById('userFilterDropdown').style.display='block';}
function toggleContactFilter(e){document.getElementById('contactFilterDropdown').style.display='block';}
function toggleClinicFilter(e){document.getElementById('clinicFilterDropdown').style.display='block';}

function filterUsers(role){
 const rows=document.querySelectorAll('#usersTable tr[data-role]');
 rows.forEach(r=>{r.style.display=(role==='all'||r.dataset.role===role)?'':'none';});
}
function filterContacts(loc){
 const rows=document.querySelectorAll('#contactsTable tr[data-location]');
 rows.forEach(r=>{r.style.display=(loc==='all'||r.dataset.location===loc)?'':'none';});
}
function filterClinics(loc){
 const rows=document.querySelectorAll('#clinicsTable tr[data-location]');
 rows.forEach(r=>{r.style.display=(loc==='all'||r.dataset.location===loc)?'':'none';});
}

// Modals
function openSettingsModal(){document.getElementById('settingsModal').style.display='flex';}
function closeSettingsModal(){document.getElementById('settingsModal').style.display='none';}
function openLogoutModal(){document.getElementById('logoutModal').style.display='flex';}
function closeLogoutModal(){document.getElementById('logoutModal').style.display='none';}
function logoutUser(){window.location.href='logout.php';}

function openAddUserModal(){document.getElementById('addUserModal').style.display='flex';}
function closeAddUserModal(){document.getElementById('addUserModal').style.display='none';}

function openAddContactModal(){document.getElementById('addContactModal').style.display='flex';}
function closeAddContactModal(){document.getElementById('addContactModal').style.display='none';}

function openAddClinicModal(){document.getElementById('addClinicModal').style.display='flex';}
function closeAddClinicModal(){document.getElementById('addClinicModal').style.display='none';}

document.getElementById('searchLogin')
.addEventListener('input', () => 
filterTable('searchLogin','loginLogsTable')
);



</script>
</body>
</html>

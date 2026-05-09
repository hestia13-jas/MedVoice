<?php
// emergency_contacts.php
session_start();
require 'db_connect.php';

// Ensure logged-in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info including role
$stmt = $conn->prepare("SELECT first_name, last_name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email, $role);
$stmt->fetch();
$stmt->close();

// Restrict access to normal users only
if($role !== 'user'){
    echo "Access denied. Only normal users can access this page.";
    exit;
}

// Fetch contacts from the database
$contacts = [];
$result = $conn->query("SELECT location, contact FROM emergency_contacts ORDER BY location ASC, contact ASC");
if($result){
    while($row = $result->fetch_assoc()){
        $contacts[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Emergency Contacts | MediVoice</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins',sans-serif; }
body { display:flex; min-height:100vh; background:#f0f2f7; color:#333; transition:.3s; }

/* Sidebar */
.sidebar { width:240px; background:linear-gradient(180deg,#3a8dff,#1c57b2); color:white; display:flex; flex-direction:column; transition:.3s; padding-bottom:20px; }
.sidebar.collapsed { width:70px; }
.sidebar-header { padding:20px; font-size:1.2rem; font-weight:600; display:flex; align-items:center; justify-content:space-between; }
.sidebar-header img { width:40px; margin-right:10px; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.3); }
.toggle-btn { background:none; border:none; color:white; font-size:1.5rem; cursor:pointer; }
.menu { margin-top:15px; display:flex; flex-direction:column; gap:5px; }
.menu a { display:flex; align-items:center; padding:12px 20px; text-decoration:none; color:white; font-weight:500; border-radius:8px; transition:.3s; }
.menu a:hover { background:rgba(255,255,255,0.15); }
.menu i { margin-right:12px; font-size:1.2rem; }

/* Main layout */
.main { flex:1; padding:32px; transition:.3s; }

/* Topbar */
.topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.profile { display:flex; align-items:center; gap:12px; cursor:pointer; transition:.3s; }
.profile img { width:45px; height:45px; border-radius:50%; border:2px solid #1c57b2; }
.profile span { font-weight:500; }

/* Back button */
.back-btn { display:inline-block; margin-bottom:20px; padding:10px 18px; background:#1c57b2; color:white; border-radius:10px; text-decoration:none; font-weight:500; transition:.3s; }
.back-btn:hover { background:#0e3c8c; }

/* Header */
h1 { font-size:1.8rem; margin-bottom:6px; }
p.muted { color:#666; font-size:0.95rem; margin-bottom:18px; }

/* Inputs */
.input-row { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
input[type="text"], select {
  padding:12px 14px;
  border:1px solid #cdd6f3;
  border-radius:8px;
  background:white;
  font-size:0.95rem;
  flex:1;
  min-width:180px;
  transition:.3s;
}
input[type="text"]:focus, select:focus { outline:none; border-color:#3a8dff; box-shadow:0 0 6px rgba(58,141,255,0.4); }

/* Cards grid */
.card-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:20px; margin-top:10px; }
.contact-card {
  background:white;
  padding:20px;
  border-radius:16px;
  box-shadow:0 10px 26px rgba(6,24,64,0.06);
  border-left:6px solid #3a8dff;
  transition: transform .28s,box-shadow .28s;
}
.contact-card:hover {
  transform:translateY(-6px);
  box-shadow:0 18px 34px rgba(6,24,64,0.12);
}
.contact-location { font-size:1.1rem; font-weight:700; color:#003d99; margin-bottom:8px; }
.contact-number { font-size:0.95rem; font-weight:500; color:#333; word-break:break-word; }

/* No results */
.muted-center { text-align:center; color:#666; margin-top:30px; font-size:1rem; }

/* Scrollbar */
.card-grid::-webkit-scrollbar { width:6px; }
.card-grid::-webkit-scrollbar-thumb { background:#3a8dff; border-radius:10px; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" role="navigation">
  <div class="sidebar-header">
    <div style="display:flex; align-items:center;">
      <img src="logobg.png" alt="Logo">
      <span>MedVoice</span>
    </div>
    <button class="toggle-btn" id="toggle-btn"><i class="fas fa-bars"></i></button>
  </div>
  <div class="menu">
    <a href="user_dashboard.php"><i class='bx bx-grid-alt'></i><span>Dashboard</span></a>
    <a href="settings.php"><i class='bx bx-cog'></i><span>Settings</span></a>
    <a href="#" id="logout-link"><i class='bx bx-log-out'></i><span>Logout</span></a>
  </div>
</div>

<!-- Main content -->
<div class="main">
  <div class="topbar">
    <div></div>
    <div class="profile" title="<?php echo htmlspecialchars($email); ?>">
      <img src="https://img.icons8.com/color/48/user-male-circle.png" alt="Profile">
      <span><?php echo htmlspecialchars($first_name ?: 'User'); ?></span>
    </div>
  </div>

  <a href="user_dashboard.php" class="back-btn">← Back to Dashboard</a>
  <h1>Emergency Contacts</h1>
  <p class="muted">Emergency contact numbers in Cavite. Search or filter by location.</p>

  <div class="input-row">
    <input type="text" id="searchInput" placeholder="Search by name or number">
    <select id="locationFilter">
      <option value="">All Locations</option>
    </select>
  </div>

  <div id="cardContainer" class="card-grid"></div>
  <p id="noResults" class="muted-center" style="display:none;">No contacts found.</p>
</div>

<!-- Logout modal -->
<div id="logout-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:999;">
  <div class="modal" style="background:white;padding:28px;border-radius:16px;width:90%;max-width:400px;text-align:center;box-shadow:0 16px 36px rgba(0,0,0,0.25);">
    <h2 style="color:#1c57b2;margin-bottom:16px;">Confirm Logout</h2>
    <p>Are you sure you want to logout?</p>
    <button class="confirm" id="confirm-logout" style="margin:8px;padding:10px 20px;background:#3a8dff;color:white;border:none;border-radius:8px;cursor:pointer;">Yes</button>
    <button class="cancel" id="cancel-logout" style="margin:8px;padding:10px 20px;background:#ff4d4d;color:white;border:none;border-radius:8px;cursor:pointer;">No</button>
  </div>
</div>

<script>
// Fetch contacts from PHP
const contacts = <?php echo json_encode($contacts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

const cardContainer = document.getElementById("cardContainer");
const searchInput = document.getElementById("searchInput");
const locationFilter = document.getElementById("locationFilter");
const noResults = document.getElementById("noResults");

function populateLocations() {
  const locations = [...new Set(contacts.map(c => c.location))].sort();
  locations.forEach(loc => {
    const opt = document.createElement('option');
    opt.value = loc;
    opt.textContent = loc;
    locationFilter.appendChild(opt);
  });
}

function renderCards() {
  const search = searchInput.value.toLowerCase();
  const filterLoc = locationFilter.value;
  const filtered = contacts.filter(c =>
    (c.contact.toLowerCase().includes(search) || c.location.toLowerCase().includes(search)) &&
    (filterLoc === "" || c.location === filterLoc)
  );

  cardContainer.innerHTML = "";
  noResults.style.display = filtered.length === 0 ? "block" : "none";

  filtered.forEach(c => {
    const card = document.createElement("div");
    card.className = "contact-card";
    card.innerHTML = `
      <div class="contact-location">${c.location}</div>
      <div class="contact-number">${c.contact}</div>
    `;
    cardContainer.appendChild(card);
  });
}

searchInput.addEventListener('input', renderCards);
locationFilter.addEventListener('change', renderCards);
populateLocations();
renderCards();

// Sidebar toggle
document.getElementById('toggle-btn').addEventListener('click', () => {
  const sidebar = document.querySelector('.sidebar');
  sidebar.classList.toggle('collapsed');
});
  
// Logout modal
const logoutLink = document.getElementById('logout-link');
const logoutModal = document.getElementById('logout-modal');
logoutLink.onclick = (e) => { e.preventDefault(); logoutModal.style.display='flex'; }
document.getElementById('cancel-logout').onclick = ()=> logoutModal.style.display='none';
document.getElementById('confirm-logout').onclick = ()=> window.location='logout.php';
</script>
</body>
</html>

<?php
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Clinic Finder</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
/* Reset & Base */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
body { display:flex; min-height:100vh; background:#f0f2f7; color:#333; transition:0.3s; }

/* SIDEBAR */
.sidebar {
    width:240px;
    background:linear-gradient(180deg,#3a8dff,#1c57b2);
    color:white;
    display:flex;
    flex-direction:column;
    padding-bottom:20px;
    transition:0.3s;
    position:fixed;
    left:0;
    top:0;
    min-height:100vh;
    z-index:999;
}
.sidebar.collapsed { width:70px; }
.sidebar-header { padding:20px; display:flex; align-items:center; justify-content:space-between; }
.sidebar-header img { width:40px; margin-right:10px; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.3); transition:0.3s; }
.sidebar-header span { font-weight:700; font-size:1.2rem; transition:0.3s; }
.sidebar.collapsed img { opacity:0; }
.sidebar.collapsed span { display:none; }
.toggle-btn { background:none; border:none; color:white; font-size:1.5rem; cursor:pointer; }

.menu { margin-top:15px; display:flex; flex-direction:column; gap:5px; }
.menu a { display:flex; align-items:center; padding:12px 20px; text-decoration:none; color:white; font-weight:500; border-radius:8px; transition:0.3s; }
.menu a span { flex:1; } /* ensure text is inside span for toggle */
.menu a:hover { background:rgba(255,255,255,0.15); }
.menu i { margin-right:12px; font-size:1.2rem; }

/* MAIN CONTENT */
.main { flex:1; margin-left:240px; padding:32px; transition:0.3s; }
.sidebar.collapsed ~ .main { margin-left:70px; }

/* Topbar */
.topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.profile { display:flex; align-items:center; gap:12px; cursor:pointer; transition:0.3s; }
.profile img { width:45px; height:45px; border-radius:50%; border:2px solid #1c57b2; }
.profile span { font-weight:500; }

/* Back button */
.btn-back { display:inline-block; margin-bottom:20px; padding:8px 16px; background:#1c57b2; color:white; border-radius:8px; text-decoration:none; font-weight:500; transition:0.3s; }
.btn-back:hover { background:#0e3c8c; }

/* Controls */
.controls { display:flex; flex-wrap:wrap; gap:12px; margin-bottom:20px; }
.search-box { position:relative; flex:1; min-width:230px; }
.search-box input { width:100%; padding:12px 14px 12px 42px; border-radius:12px; border:1px solid #ccc; font-size:14px; outline:none; transition:0.3s; }
.search-box input:focus { border-color:#1c57b2; box-shadow:0 0 8px rgba(58,141,255,0.3); }
.search-box i { position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#555; font-size:1.2rem; transition:0.25s; }
.search-box input:focus + i { color:#1c57b2; transform:translateY(-50%) scale(1.2); }
select { padding:12px; border-radius:12px; border:1px solid #ccc; background:white; min-width:160px; transition:0.3s; }
select:focus { border-color:#1c57b2; box-shadow:0 0 8px rgba(58,141,255,0.3); }

/* Clinic List */
.clinic-list { max-height:70vh; overflow-y:auto; padding-right:6px; display:flex; flex-direction:column; gap:12px; }

/* Scrollbar */
.clinic-list::-webkit-scrollbar { width:8px; }
.clinic-list::-webkit-scrollbar-thumb { background:#bfc9e8; border-radius:10px; }

/* Clinic Row/List Style */
.clinic-card {
    background:white;
    padding:16px 20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    transition:0.3s;
}
.clinic-card:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(0,0,0,0.12); }

.clinic-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
.clinic-name { font-weight:600; font-size:1.15rem; color:#1c57b2; }
.clinic-location { font-size:0.95rem; color:#555; }

.clinic-middle { font-size:0.9rem; color:#555; margin-bottom:6px; }
.clinic-bottom { display:flex; justify-content:space-between; align-items:center; }
.clinic-barangay { font-size:0.9rem; color:#555; }
.view-map { padding:6px 12px; background:#3a8dff; color:white; border-radius:8px; font-weight:500; text-decoration:none; font-size:0.85rem; transition:0.3s; }
.view-map:hover { background:#0e3c8c; }

/* Responsive */
@media (max-width:640px) { .clinic-card { flex-direction:column; } .clinic-bottom { flex-direction:column; gap:6px; align-items:flex-start; } }
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div style="display:flex; align-items:center;">
        <img src="logobg.png">
        <span>MedVoice</span>
      </div>
      <button class="toggle-btn" id="toggle-btn">☰</button>
    </div>

    <div class="menu">
      <a href="user_dashboard.php"><i class='bx bx-grid-alt'></i><span>Dashboard</span></a>
      <a href="settings.php"><i class='bx bx-cog'></i><span>Settings</span></a>
      <a href="logout.php"><i class='bx bx-log-out'></i><span>Logout</span></a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="topbar">
      <div></div>
      <div class="profile">
        <img src="https://img.icons8.com/color/48/user-male-circle.png">
        <span><?= htmlspecialchars($first_name ?: 'User'); ?></span>
      </div>
    </div>

    <a href="user_dashboard.php" class="btn-back">← HOME</a>

    <h1 style="margin-bottom:6px;">Clinic Finder</h1>
    <p style="color:#666; margin-bottom:16px;">Find clinics around Imus, Cavite. Use search and filters below.</p>

    <!-- FILTERS & SEARCH -->
    <div class="controls">
      <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search clinic name...">
        <i class='bx bx-search'></i>
      </div>

      <select id="barangayFilter">
        <option value="">All Barangays</option>
      </select>

      <select id="typeFilter">
        <option value="">All Types</option>
      </select>

      <select id="sortSelect">
        <option value="az">Sort: A → Z</option>
        <option value="za">Sort: Z → A</option>
      </select>
    </div>

    <!-- SCROLL LIST -->
    <div class="clinic-list" id="clinicList">
      <p style="color:#666;">Loading clinics…</p>
    </div>
</div>

<script>
const clinicList = document.getElementById("clinicList");
const searchInput = document.getElementById("searchInput");
const barangayFilter = document.getElementById("barangayFilter");
const typeFilter = document.getElementById("typeFilter");
const sortSelect = document.getElementById("sortSelect");

let clinics = [];

function escapeHtml(txt){
  return txt.replace(/[&<>"']/g,m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[m]));
}

async function loadClinics() {
  clinicList.innerHTML = `<p style="color:#666;">Loading clinics…</p>`;
  try {
    const res = await fetch("fetch_clinics.php");
    clinics = await res.json();
    populateDropdowns();
    renderClinics();
  } catch(e){
    clinicList.innerHTML = `<p style="color:red;">Failed to load clinics.</p>`;
  }
}

function populateDropdowns() {
  let barangays = [...new Set(clinics.map(c => c.barangay).filter(Boolean))];
  barangays.forEach(brgy => {
    barangayFilter.innerHTML += `<option value="${escapeHtml(brgy)}">${escapeHtml(brgy)}</option>`;
  });

  let types = [...new Set(clinics.map(c => c.type).filter(Boolean))];
  types.forEach(t => {
    typeFilter.innerHTML += `<option value="${escapeHtml(t)}">${escapeHtml(t)}</option>`;
  });
}

function renderClinics() {
  const searchVal = searchInput.value.toLowerCase();
  const brgy = barangayFilter.value;
  const type = typeFilter.value;
  const sort = sortSelect.value;

  let filtered = clinics.filter(c =>
    c.clinic_name.toLowerCase().includes(searchVal) &&
    (brgy === "" || c.barangay === brgy) &&
    (type === "" || c.type === type)
  );

  filtered.sort((a,b) =>
    sort === "az"
      ? a.clinic_name.localeCompare(b.clinic_name)
      : b.clinic_name.localeCompare(a.clinic_name)
  );

  if(filtered.length === 0){
    clinicList.innerHTML = `<p style="color:#666;">No clinics found.</p>`;
    return;
  }

  clinicList.innerHTML = filtered.map(c => {
    const loc = c.location || "";
    const gmap = "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(loc);

    return `
      <div class="clinic-card">
        <div class="clinic-top">
          <div class="clinic-name">${escapeHtml(c.clinic_name)}</div>
          <div class="clinic-location">${escapeHtml(loc)}</div>
        </div>
        <div class="clinic-middle"><b>Type:</b> ${escapeHtml(c.type || "")}</div>
        <div class="clinic-bottom">
          <div class="clinic-barangay">${escapeHtml(c.barangay || "")}</div>
          <a class="view-map" href="${gmap}" target="_blank">View in Maps</a>
        </div>
      </div>
    `;
  }).join("");
}

searchInput.oninput = renderClinics;
barangayFilter.onchange = renderClinics;
typeFilter.onchange = renderClinics;
sortSelect.onchange = renderClinics;

loadClinics();

// Sidebar toggle
const toggleBtn = document.getElementById('toggle-btn');
toggleBtn.addEventListener('click', () => {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');

    // toggle menu text
    document.querySelectorAll('.menu a span').forEach(span => {
        span.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
    });

    // toggle MedVoice logo text
    const logoText = document.querySelector('.sidebar-header span');
    logoText.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
});
</script>
</body>
</html>

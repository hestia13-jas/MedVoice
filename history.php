<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info including role
$userStmt = $conn->prepare("SELECT first_name, email, role FROM users WHERE id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userStmt->bind_result($first_name, $email, $role);
$userStmt->fetch();
$userStmt->close();

// Check that the user is a normal 'user', not admin
if($role !== 'user'){
    echo "Access denied. Only normal users can access this page.";
    exit;
}

// Fetch history using correct column names
$query = "SELECT id, symptoms_text, detected_symptoms, related_conditions, date_diagnosed
          FROM symptom_history
          WHERE user_id = ?
          ORDER BY date_diagnosed DESC";
$stmt = $conn->prepare($query);
if (!$stmt) { die("SQL ERROR: " . $conn->error); }
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Symptoms History</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
/* Reset */
* { box-sizing: border-box; margin:0; padding:0; font-family:'Poppins',sans-serif; }

/* Body & Layout */
body { display:flex; min-height:100vh; background:#f0f2f7; color:#333; transition:0.3s; }

/* Sidebar */
.sidebar { width:240px; background:linear-gradient(180deg,#3a8dff,#1c57b2); color:white; display:flex; flex-direction:column; transition:0.3s; padding-bottom:20px; }
.sidebar.collapsed { width:70px; }
.sidebar-header { padding:20px; font-size:1.2rem; font-weight:600; display:flex; align-items:center; justify-content:space-between; }
.sidebar-header img { width:40px; margin-right:10px; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.3); }
.toggle-btn { background:none; border:none; color:white; font-size:1.5rem; cursor:pointer; }
.menu { margin-top:15px; display:flex; flex-direction:column; gap:5px; }
.menu a { display:flex; align-items:center; padding:12px 20px; text-decoration:none; color:white; font-weight:500; border-radius:8px; transition:0.3s; }
.menu a:hover { background:rgba(255,255,255,0.15); }
.menu i { margin-right:12px; font-size:1.2rem; }

/* Main layout */
.main { flex:1; padding:32px; }

/* Topbar */
.topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
.profile { display:flex; align-items:center; gap:12px; cursor:pointer; transition:0.3s; }
.profile img { width:45px; height:45px; border-radius:50%; border:2px solid #1c57b2; }
.profile span { font-weight:500; }

/* Header */
h1 { font-size:1.8rem; margin-bottom:10px; color:#1c57b2; }
.back-btn { display:inline-block; margin-bottom:20px; padding:8px 16px; background:#1c57b2; color:white; border-radius:8px; text-decoration:none; font-weight:500; transition:0.3s; }
.back-btn:hover { background:#0e3c8c; }

/* Search bar */
#search-bar { margin-bottom:24px; display:flex; gap:12px; }
#search-input { flex:1; padding:12px 16px; border-radius:12px; border:1px solid #ccc; font-size:14px; outline:none; transition:0.3s; }
#search-input:focus { border-color:#1c57b2; box-shadow:0 0 8px rgba(58,141,255,0.3); }

/* Entries list as professional cards */
.entries { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:16px; }
.entry { background:white; padding:16px 20px; border-radius:16px; box-shadow:0 6px 18px rgba(0,0,0,0.08); cursor:pointer; transition:0.3s; position:relative; display:flex; flex-direction:column; border-left:6px solid #3a8dff; }
.entry:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(0,0,0,0.12); }
.entry .top-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
.entry .symptoms-text { font-weight:600; font-size:1rem; color:#1c57b2; }
.entry .archive-btn { background:none; border:none; color:#ff4d4d; font-size:1.2rem; cursor:pointer; transition:0.3s; }
.entry .archive-btn:hover { color:#e60000; }
.entry .bottom-row { font-size:13px; color:#555; display:flex; justify-content:space-between; }
.entry .bottom-row span { font-weight:500; }

/* Modal background */
.modal-bg {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  z-index: 999;
}

/* Modal box */
.modal {
  background: #fff;
  padding: 30px 25px;
  border-radius: 16px;
  width: 90%;
  max-width: 500px;
  position: relative;
  box-shadow: 0 16px 36px rgba(0,0,0,0.25);
  animation: slideDown .3s ease forwards;
}

/* Close button */
.close-btn {
  position: absolute;
  top: 15px; right: 15px;
  background: #ff4d4d;
  border: none;
  color: #fff;
  padding: 6px 12px;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.2s;
}
.close-btn:hover {
  background: #e60000;
}

/* Modal title */
.modal-title {
  text-align: center;
  font-weight: bold;
  font-size: 1.6rem;
  margin-bottom: 20px;
}

/* Labels */
.modal-label {
  color: red;
  font-weight: bold;
}

/* Stop speech button */
#stop-speech {
  margin-top: 20px;
  padding: 10px 18px;
  border: none;
  background: #3a8dff;
  color: white;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s;
}
#stop-speech:hover {
  background: #0e3c8c;
}

/* Animation */
@keyframes slideDown {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Animations */
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
@keyframes slideDown { from {transform:translateY(-20px); opacity:0;} to {transform:translateY(0); opacity:1;} }

/* Responsive */
@media (max-width: 640px) { .entries { grid-template-columns:1fr; } }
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
    <a href="logout.php"><i class='bx bx-log-out'></i><span>Logout</span></a>
  </div>
</div>

<!-- Main content -->
<div class="main">
  <div class="topbar">
    <div></div>
    <div class="profile" title="<?php echo htmlspecialchars($email); ?>">
      <img src="https://img.icons8.com/color/48/user-male-circle.png">
      <span><?php echo htmlspecialchars($first_name ?: "User"); ?></span>
    </div>
  </div>

  <a href="user_dashboard.php" class="back-btn">← HOME</a>
  <h1>Symptoms History</h1>
  <p class="muted">Click a symptom card to view full patient information. Archive individual records if needed.</p>

  <!-- Search bar -->
  <div id="search-bar">
      <input type="text" id="search-input" placeholder="Search symptoms, conditions, or date...">
  </div>

  <!-- Entries -->
  <div class="entries">
  <?php if ($result->num_rows == 0): ?>
      <p>No history records found.</p>
  <?php else: ?>
      <?php while ($row = $result->fetch_assoc()): ?>
      <div class="entry"
           data-symptoms-text="<?php echo htmlspecialchars($row['symptoms_text']); ?>"
           data-detected="<?php echo htmlspecialchars($row['detected_symptoms']); ?>"
           data-conditions="<?php echo htmlspecialchars($row['related_conditions']); ?>"
           data-date="<?php echo date("F d, Y h:i A", strtotime($row['date_diagnosed'])); ?>">
        <div class="top-row">
          <div class="symptoms-text"><?php echo htmlspecialchars($row['detected_symptoms']); ?></div>
          <button class="archive-btn" title="Archive">&#128465;</button>
        </div>
        <div class="bottom-row">
          <span><?php echo date("M d, Y", strtotime($row['date_diagnosed'])); ?></span>
          <span><?php echo count(explode(',', $row['related_conditions'])); ?> conditions</span>
        </div>
      </div>
      <?php endwhile; ?>
  <?php endif; ?>
  </div>
</div>

<!-- Modal -->
<div class="modal-bg" id="modal-bg">
  <div class="modal">
    <button class="close-btn" id="close-modal">X</button>
    <h2 class="modal-title">Patient Symptom Record</h2>
    
    <p><span class="modal-label">Date Diagnosed:</span> <span id="modal-date"></span></p>
    <p><span class="modal-label">Entered Symptoms:</span> <span id="modal-symptoms-text"></span></p>
    <p><span class="modal-label">Detected Symptoms:</span> <span id="modal-detected"></span></p>
    <p><span class="modal-label">Possible Conditions:</span> <span id="modal-conditions"></span></p>
    
    <button id="stop-speech">Stop Speaking</button>
  </div>
</div>



<script>
// Example JS to open/close modal
const modalBg = document.getElementById('modal-bg');
const closeModal = document.getElementById('close-modal');

closeModal.onclick = () => modalBg.style.display = 'none';

// Example function to populate modal data
function openPatientModal(data){
  document.getElementById('modal-date').textContent = data.date;
  document.getElementById('modal-symptoms-text').textContent = data.enteredSymptoms;
  document.getElementById('modal-detected').textContent = data.detectedSymptoms;
  document.getElementById('modal-conditions').textContent = data.conditions;
  modalBg.style.display = 'flex';
}
</script>


<script>
// Sidebar toggle
document.getElementById('toggle-btn').onclick = () => {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
    document.querySelectorAll('.menu a span').forEach(span => span.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline');
};

// Speech functionality
let currentUtterance = null;

// Modal open & speech
document.querySelectorAll('.entry').forEach(entry => {
    const archiveBtn = entry.querySelector('.archive-btn');
    archiveBtn.addEventListener('click', e => {
        e.stopPropagation();
        const id = entry.dataset.id || null;
        if(!id) return;
        if(confirm("Move this record to archive?")){
            fetch('archive_symptom_history.php',{
                method:'POST',
                headers:{ 'Content-Type':'application/x-www-form-urlencoded' },
                body:`id=${id}`
            }).then(r=>r.text()).then(res=>{
                alert(res);
                entry.remove();
            });
        }
    });

    entry.addEventListener('click', () => {
        const modalBg = document.getElementById('modal-bg');
        modalBg.style.display = 'flex';
        document.getElementById('modal-date').textContent = entry.dataset.date;
        document.getElementById('modal-symptoms-text').textContent = entry.dataset.symptomsText;
        document.getElementById('modal-detected').textContent = entry.dataset.detected;
        document.getElementById('modal-conditions').textContent = entry.dataset.conditions || "No diagnosis";

        if(currentUtterance) window.speechSynthesis.cancel();
        const text = `Date diagnosed: ${entry.dataset.date}. Entered symptoms: ${entry.dataset.symptomsText}. Detected symptoms: ${entry.dataset.detected}. Possible conditions: ${entry.dataset.conditions || "None"}.`;
        currentUtterance = new SpeechSynthesisUtterance(text);
        window.speechSynthesis.speak(currentUtterance);
    });
});

// Stop speech
document.getElementById('stop-speech').addEventListener('click', () => {
    window.speechSynthesis.cancel();
    currentUtterance = null;
});

// Close modal
document.getElementById('close-modal').addEventListener('click', () => {
    document.getElementById('modal-bg').style.display = 'none';
    window.speechSynthesis.cancel();
    currentUtterance = null;
});

// Search functionality
document.getElementById('search-input').addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.entry').forEach(entry => {
        const text = (entry.dataset.symptomsText + " " + entry.dataset.detected + " " + entry.dataset.conditions + " " + entry.dataset.date).toLowerCase();
        entry.style.display = text.includes(query) ? 'flex' : 'none';
    });
});
</script>

</body>
</html>

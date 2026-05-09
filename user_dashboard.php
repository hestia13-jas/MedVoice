<?php
session_start();
require 'db_connect.php';

// Ensure logged-in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch user info with role check
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT first_name, last_name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email, $role);
$stmt->fetch();
$stmt->close();

// Check that the user is a normal 'user', not admin
if($role !== 'user'){
    echo "Access denied. Only normal users can access this page.";
    exit;
}

// ================== DASHBOARD STATS ==================

// Total symptom checks (all time)
$totalChecks = 0;
$stmt = $conn->prepare("
  SELECT COUNT(*) 
  FROM symptom_history 
  WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($totalChecks);
$stmt->fetch();
$stmt->close();

// Last check date
$lastCheck = "None";
$stmt = $conn->prepare("
  SELECT date_diagnosed 
  FROM symptom_history 
  WHERE user_id = ? 
  ORDER BY date_diagnosed DESC 
  LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($lastCheckDate);
if ($stmt->fetch()) {
    $lastCheck = date("M d, Y", strtotime($lastCheckDate));
}
$stmt->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>MediVoice Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* Base */
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body { background:#f0f2f7; display:flex; min-height:100vh; color:#333; transition:0.3s; overflow-x:hidden; }

/* Sidebar */
.sidebar { width:240px; background:linear-gradient(180deg,#3a8dff,#1c57b2); color:white; display:flex; flex-direction:column; padding-bottom:20px; transition:0.3s; }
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
.search-bar input { padding:12px 16px; border-radius:12px; border:1px solid #ccc; font-size:14px; outline:none; width:320px; transition:0.3s; }
.search-bar input:focus { border-color:#1c57b2; box-shadow:0 0 8px rgba(58,141,255,0.3); }
.profile { display:flex; align-items:center; gap:12px; cursor:pointer; transition:0.3s; }
.profile img { width:45px; height:45px; border-radius:50%; border:2px solid #1c57b2; }
.profile span { font-weight:500; }
.profile-link .profile {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  transition: 0.3s;
}

.profile-link .profile:hover {
  opacity: 0.85;
}
/* Section title */
.section-title { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; font-size:1.2rem; color:#1c57b2; font-weight:600; }

/* Quick Access Cards */
.quick-access { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; }
.card { background:white; border-radius:16px; padding:20px; box-shadow:0 6px 18px rgba(0,0,0,0.08); cursor:pointer; transition:0.3s; display:flex; flex-direction:column; border-left:6px solid #3a8dff; min-height:120px; text-decoration:none; color:inherit; }
.card:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(0,0,0,0.12); }
.card h2 { font-size:1.1rem; font-weight:600; color:#1c57b2; margin-bottom:8px; }
.card p { font-size:14px; color:#555; margin-bottom:6px; }
.card .muted { font-size:13px; color:#777; }

/* Symptom Checker Modal */
.modal { display:none; position:fixed; z-index:1200; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.45); justify-content:center; align-items:center; padding:20px; overflow-y:auto; max-height:100vh; }
.modal.open { display:flex; }
.modal-content {
    background:white;
    border-radius:16px;
    padding:20px;
    width:100%;
    max-width:960px;
    max-height:90vh;
    overflow-y:auto;
    display:grid;
    grid-template-columns:1fr 360px;
    gap:20px;
    box-shadow:0 16px 36px rgba(0,0,0,0.25);
    position:relative;
}
.modal-right { padding:12px; background:#fbfdff; border-radius:12px; border:1px solid #edf3ff; }
.close-btn { position:absolute; right:16px; top:16px; font-size:1.4rem; background:none; border:none; cursor:pointer; color:#555; }

/* Symptom Checker Controls */
textarea#symptom-input { width:100%; min-height:120px; padding:12px 14px; border-radius:12px; border:1px solid #e6ecff; font-size:14px; resize:vertical; outline:none; background:#fbfdff; }
.controls-row { display:flex; gap:10px; margin-top:10px; align-items:center; flex-wrap:wrap; }
button.btn { border:none; padding:10px 14px; border-radius:12px; cursor:pointer; font-weight:600; }
button.primary { background:#3a8dff; color:white; }
button.positive { background:#1a9c6e; color:white; }
button#stopSpeakBtn { background:#ff4d4d; color:white; }

/* Tags and results */
.tag { display:inline-block; background:#e9f0ff; color:#0346b4; padding:6px 10px; border-radius:999px; font-weight:600; margin-right:6px; margin-top:6px; }
.results-list { list-style:none; padding-left:0; margin-top:8px; }
.results-list li { background:#eef3ff; padding:10px; border-radius:8px; margin-bottom:8px; border-left:4px solid #4b6cff; }

.history-icon {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  width: 40px;
  height: 40px;
  background: #fff;
  border-radius: 50%;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  color: #3a8dff; /* Icon color */
  text-decoration: none;
  font-size: 1.2rem;
  transition: transform 0.2s, box-shadow 0.2s;
}

.history-icon:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
/* Responsive */
@media (max-width:960px){
  .modal-content { grid-template-columns:1fr; max-width:92%; }
  .modal-right { display:none; }
}

/* Optional: Adjust logout modal specific styles */
#logoutModal .modal-content h2 { font-size:1.3rem; }
#logoutModal .modal-content p { font-size:1rem; color:#555; }


</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div style="display:flex; align-items:center;">
      <img src="logobg.png" alt="Logo">
      <span>MedVoice</span>
    </div>
    <button class="toggle-btn" id="toggle-btn"><i class="fas fa-bars"></i></button>
  </div>

  <div class="menu">
  <a href="user_dashboard.php" data-speak="Dashboard">
    <i class='bx bx-grid-alt'></i><span>Dashboard</span>
  </a>

  <a href="settings.php" data-speak="Settings">
    <i class='bx bx-cog'></i><span>Settings</span>
  </a>

  <a href="#" id="logout-link" data-speak="Logout">
    <i class='bx bx-log-out'></i><span>Logout</span>
  </a>
</div>
</div>

<!-- Main -->
<div class="main" id="main">

  <div class="topbar">
    <a href="settings.php" class="profile-link" title="<?php echo htmlspecialchars($email); ?>" style="text-decoration:none;">
  <div class="profile">
    <img src="https://img.icons8.com/color/48/user-male-circle.png" alt="Profile" />
    <span><?php echo htmlspecialchars($first_name ?: 'User'); ?></span>
  </div>
</a>
  </div>

  <!-- Welcome Card -->
<div class="card"
     style="border-left-color:#1a9c6e; margin-bottom:24px;"
     data-speak="Welcome back <?php echo htmlspecialchars($first_name ?: 'User'); ?>. Your personal health assistant is ready to help you today.">

  <h2>
    👋 Welcome back, <?php echo htmlspecialchars($first_name ?: 'User'); ?>
  </h2>
  <p>Your personal health assistant is ready to help you today.</p>
  <div class="muted small">
    Stay aware • Stay healthy • Powered by MediVoice
  </div>
</div>

<div>
<!-- Health Summary Stats -->
<div class="quick-access" style="margin-bottom:30px;">

  <div class="card" style="border-left-color:#f5a623;" data-speak="You have <?php echo $totalChecks; ?> symptom checks">
    <h2>🩺 <?php echo $totalChecks; ?></h2>
    <p>Symptom Checks</p>
    <div class="muted small">All time</div>
  </div>

  <div class="card" style="border-left-color:#f5a623;" data-speak="Last symptom check was <?php echo $lastCheck; ?>">
    <h2>⏱ <?php echo $lastCheck; ?></h2>
    <p>Last Check</p>
    <div class="muted small">Most recent activity</div>
  </div>
</div>

  <div class="section-title">
    <div>Quick Access</div>
    <div>
     <a href="history.php" class="history-icon" title="History" data-speak="History">

  <i class="fas fa-history"></i>
</a>
    </div>
  </div>

<div class="quick-access">
  <div class="card" id="openSymptomCard" data-speak="Symptoms Checker">
    <h2>Symptoms Checker</h2>
    <p>Check symptoms by typing or voice and get guidance.</p>
    <div class="muted small">Voice-enabled • Offline matcher</div>
  </div>

  <a href="clinic_finder.php" class="card" data-speak="Clinic Finder">
    <h2>Clinic Finder</h2>
    <p>Explore nearby clinics and hospitals.</p>
  </a>

  <a href="health_tips.php" class="card" data-speak="Health Tips">
    <h2>Health Tips</h2>
    <p>Daily health advice</p>
  </a>

  <a href="emergency_contacts.php" class="card" data-speak="Emergency Contacts">
    <h2>Emergency Contacts</h2>
    <p>Access emergency numbers</p>
  </a>
</div>

</div>


</div>

</div>

<!-- SYMPTOM CHECKER MODAL -->
<div class="modal" id="symptomModal">
  <div class="modal-content">
    <button class="close-btn" id="symptomCloseBtn">✖</button>

    <div class="modal-left">
      <h2>Symptom Checker</h2>

      <textarea id="symptom-input" placeholder="Describe your symptoms..."></textarea>

      <div class="controls-row">
        <button id="speak-btn" class="btn primary">🎙️ Click to Speak</button>
        <button id="analyze-btn" class="btn positive">Analyze</button>
        <button id="stopSpeakBtn" class="btn" style="background:#ff4d4d;color:white;">🛑 Stop Speaking</button>
      </div>

      <h3 style="margin-top:20px;">Detected Symptoms</h3>
      <div id="detected-tags"></div>

      <h3 style="margin-top:20px;">Possible Related Conditions</h3>
      <div id="results"></div>

      <div id="advice-block" style="margin-top:15px;"></div>
    </div>

    <div class="modal-right">
      <h3>History</h3>
      <div class="history-box" id="history-list"><div class="muted">Loading...</div></div>
    </div>

  </div>
</div>

<!-- LOGOUT CONFIRMATION MODAL -->
<div class="modal" id="logoutModal">
  <div class="modal-content" style="max-width:400px; grid-template-columns:1fr; text-align:center; padding:30px;">
    <h2 style="color:#ff4d4d; font-weight:700; margin-bottom:20px;">Confirm Logout</h2>
    <p style="margin-bottom:25px;">Are you sure you want to log out?</p>
    <div style="display:flex; justify-content:center; gap:15px;">
      <button id="cancelLogout" class="btn" style="background:#ccc;color:#333;">Cancel</button>
      <button id="confirmLogout" class="btn primary">Logout</button>
    </div>
  </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", () => {
    const symptomModal = document.getElementById('symptomModal');
    const openSymptomCard = document.getElementById('openSymptomCard');
    const symptomCloseBtn = document.getElementById('symptomCloseBtn');
    const symptomInput = document.getElementById('symptom-input');
    const analyzeBtn = document.getElementById('analyze-btn');
    const detectedTags = document.getElementById('detected-tags');
    const resultsDiv = document.getElementById('results');
    const adviceBlock = document.getElementById('advice-block');
    const historyList = document.getElementById('history-list');
    const speakBtn = document.getElementById('speak-btn');
    const stopSpeakBtn = document.getElementById('stopSpeakBtn');

    // STOP SPEAKING
    stopSpeakBtn.addEventListener("click", () => speechSynthesis.cancel());

  

    // Symptom Data
    const symptomsData = [
        { symptom: "fever", keywords: ["fever","high temperature","temperature","high temp","feverish"], possible_diseases: ["Flu","COVID-19","Infection","Dengue"] },
        { symptom: "fatigue", keywords: ["fatigue","tired","exhausted","weak","low energy"], possible_diseases: ["Anemia","CFS","Thyroid Issues","Flu"] },
        { symptom: "headache", keywords: ["headache","head hurts","migraine","pain in head"], possible_diseases: ["Migraine","Tension Headache","Flu"] },
        { symptom: "cough", keywords: ["cough","coughing","dry cough","wet cough"], possible_diseases: ["Common Cold","Bronchitis","COVID-19","Pneumonia"] },
        { symptom: "shortness of breath", keywords: ["shortness of breath","difficulty breathing","cant breathe","breathless"], possible_diseases: ["Asthma","Pneumonia","COPD"] },
        { symptom: "sore throat", keywords: ["sore throat","throat pain","pain swallowing"], possible_diseases: ["Tonsillitis","Common Cold","Flu"] },
        { symptom: "runny nose", keywords: ["runny nose","nasal drip","stuffy nose"], possible_diseases: ["Allergy","Cold","Sinusitis"] },
        { symptom: "nausea", keywords: ["nausea","queasy","sick"], possible_diseases: ["Gastritis","Food Poisoning","Pregnancy"] },
        { symptom: "vomiting", keywords: ["vomiting","throwing up","puke"], possible_diseases: ["Food Poisoning","Gastroenteritis","Migraine"] },
        { symptom: "abdominal pain", keywords: ["abdominal pain","stomach pain","tummy ache"], possible_diseases: ["Appendicitis","Ulcer","Gallstones"] },
        { symptom: "diarrhea", keywords: ["diarrhea","loose stool","runny poop"], possible_diseases: ["Infection","IBS","Food Poisoning"] }
    ];

    function normalize(text) {
        return text.toLowerCase().replace(/[^a-z0-9\s]/g, " ").trim();
    }

    function analyzeSymptomsLocal(text) {
        const n = normalize(text);
        const words = n.split(" ");
        return symptomsData.filter(entry => {
            return entry.keywords.some(k => {
                const kw = k.toLowerCase();
                if (n.includes(kw)) return true;
                if (words.some(w => kw.includes(w) || w.includes(kw))) return true;
                let count = 0;
                kw.split(" ").forEach(piece => { if (n.includes(piece)) count++; });
                return count >= Math.ceil(kw.split(" ").length / 2);
            });
        });
    }

    function speakAnalysis(list) {
        if (!window.speechSynthesis) return;
        speechSynthesis.cancel();
        const msg = "Based on your symptoms, possible related conditions include: " +
            list.map(i => i[0]).join(", ") + ". This is not a diagnosis.";
        const utter = new SpeechSynthesisUtterance(msg);
        utter.rate = 1; utter.pitch = 1;
        speechSynthesis.speak(utter);
    }

    function renderResults(symptoms) {
        detectedTags.innerHTML = "";
        resultsDiv.innerHTML = "";
        adviceBlock.innerHTML = "";

        if (symptoms.length === 0) {
            detectedTags.innerHTML = "<div class='muted'>No symptoms detected.</div>";
            resultsDiv.innerHTML = "<div class='muted'>No matching conditions found.</div>";
            return { detectedSymptoms: [], relatedConditions: [] };
        }

        const diseaseMap = {};

        symptoms.forEach(s => {
            const tag = document.createElement("span");
            tag.className = "tag";
            tag.textContent = s.symptom;
            detectedTags.appendChild(tag);

            s.possible_diseases.forEach(d => {
                diseaseMap[d] = (diseaseMap[d] || 0) + 1;
            });
        });

        const sorted = Object.entries(diseaseMap).sort((a, b) => b[1] - a[1]);
        resultsDiv.innerHTML = "<ul class='results-list'>" +
            sorted.map(r => `<li>${r[0]} (${r[1]} matches)</li>`).join("") +
            "</ul>";

        adviceBlock.innerHTML = "<p class='muted small'>This is not a diagnosis. Consult a doctor if needed.</p>";

        speakAnalysis(sorted);

        return {
            detectedSymptoms: symptoms.map(s => s.symptom),
            relatedConditions: sorted.map(r => r[0])
        };
    }

    function fetchHistory() {
        fetch("fetch_symptom_history.php")
            .then(r => r.json())
            .then(data => {
                historyList.innerHTML = "";
                if (data.length === 0) {
                    historyList.innerHTML = "<div class='muted'>No history found.</div>";
                    return;
                }
                data.reverse().forEach(entry => {
                    const div = document.createElement("div");
                    div.className = "history-item";
                    div.innerHTML = `
                        <strong>Input:</strong> ${entry.symptoms_text}<br>
                        <strong>Detected:</strong> ${entry.detected_symptoms || "None"}<br>
                        <strong>Conditions:</strong> ${entry.related_conditions || "None"}<br>
                        <small>${entry.date_diagnosed}</small>
                    `;
                    historyList.appendChild(div);
                });
            });
    }

    function saveToHistory(symptomsText, detectedSymptoms = [], relatedConditions = []) {
        fetch("save_symptom_history.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `symptoms=${encodeURIComponent(symptomsText)}&detected_symptoms=${encodeURIComponent(detectedSymptoms.join(", "))}&related_conditions=${encodeURIComponent(relatedConditions.join(", "))}`
        }).then(() => fetchHistory());
    }

    // MODAL OPEN/CLOSE
    openSymptomCard.addEventListener("click", () => { symptomModal.classList.add("open"); fetchHistory(); });
    symptomCloseBtn.addEventListener("click", () => { symptomModal.classList.remove("open"); speechSynthesis.cancel(); });
    symptomModal.addEventListener("click", e => { if (e.target === symptomModal) { symptomModal.classList.remove("open"); speechSynthesis.cancel(); } });
    document.addEventListener("keydown", e => { if (e.key === "Escape" && symptomModal.classList.contains("open")) { symptomModal.classList.remove("open"); speechSynthesis.cancel(); } });

    // ANALYZE BUTTON
    analyzeBtn.addEventListener("click", () => {
        const text = symptomInput.value.trim();
        if (!text) { alert("Please enter symptoms."); return; }
        const result = renderResults(analyzeSymptomsLocal(text));
        saveToHistory(text, result.detectedSymptoms, result.relatedConditions);
    });

    // VOICE RECOGNITION
    if ("webkitSpeechRecognition" in window) {
        const SR = new webkitSpeechRecognition();
        SR.lang = "en-US"; SR.interimResults = false;

        speakBtn.addEventListener("click", () => { SR.start(); speakBtn.textContent = "🎙️ Listening..."; });

        SR.addEventListener("result", e => {
            const transcript = e.results[0][0].transcript;
            symptomInput.value = transcript;
            const result = renderResults(analyzeSymptomsLocal(transcript));
            saveToHistory(transcript, result.detectedSymptoms, result.relatedConditions);
        });

        SR.addEventListener("speechend", () => { SR.stop(); speakBtn.textContent = "🎙️ Click to Speak"; });
    }

});

// Sidebar toggle
const toggleBtn = document.getElementById('toggle-btn');
toggleBtn.addEventListener('click', () => {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
    
    document.querySelectorAll('.menu a span').forEach(span => {
        span.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
    });
});



document.addEventListener("DOMContentLoaded", () => {
  const logoutModal = document.getElementById("logoutModal");
  const logoutLink = document.getElementById("logout-link");
  const cancelLogout = document.getElementById("cancelLogout");
  const confirmLogout = document.getElementById("confirmLogout");

  logoutLink.addEventListener("click", (e) => {
    e.preventDefault();
    logoutModal.classList.add("open");
  });

  cancelLogout.addEventListener("click", () => {
    logoutModal.classList.remove("open");
  });

  confirmLogout.addEventListener("click", () => {
    window.location.href = "logout.php";
  });

  // Close modal if clicking outside content
  logoutModal.addEventListener("click", (e) => {
    if (e.target === logoutModal) logoutModal.classList.remove("open");
  });

  // Close with Escape key
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && logoutModal.classList.contains("open")) {
      logoutModal.classList.remove("open");
    }
  });
});
function speak(text) {
    window.speechSynthesis.cancel(); // stop previous speech
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = "en-US";
    utterance.rate = 1;
    window.speechSynthesis.speak(utterance);
  }

  document.querySelectorAll('.menu a').forEach(link => {
    link.addEventListener('click', function () {
      const text = this.getAttribute('data-speak');
      if (text) speak(text);
    });
  });

  function speak(text) {
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = "en-US";
    utterance.rate = 1;
    window.speechSynthesis.speak(utterance);
  }

  document.querySelectorAll('[data-speak]').forEach(el => {
    el.addEventListener('click', function () {
      speak(this.getAttribute('data-speak'));
    });
  });
</script>
</body>
</html>

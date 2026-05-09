<?php
session_start();
require 'db_connect.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT first_name, last_name, email, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email, $role);
$stmt->fetch();
$stmt->close();

// Restrict access to normal users
if (strtolower(trim($role)) !== 'user') {
    echo "Access denied. Only users with role 'user' can access this page.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Health Tips | MediVoice</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
/* Reset & body */
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',sans-serif}
body{display:flex;min-height:100vh;background:#f0f2f7;color:#333;transition:.3s}

/* Sidebar */
.sidebar{width:240px;background:linear-gradient(180deg,#3a8dff,#1c57b2);color:white;display:flex;flex-direction:column;transition:.3s;padding-bottom:20px}
.sidebar.collapsed{width:70px}
.sidebar-header{padding:20px;font-size:1.2rem;font-weight:600;display:flex;align-items:center;justify-content:space-between}
.sidebar-header img{width:40px;margin-right:10px;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.3)}
.toggle-btn{background:none;border:none;color:white;font-size:1.5rem;cursor:pointer}
.menu{margin-top:15px;display:flex;flex-direction:column;gap:5px}
.menu a{display:flex;align-items:center;padding:12px 20px;text-decoration:none;color:white;font-weight:500;border-radius:8px;transition:.3s}
.menu a:hover{background:rgba(255,255,255,0.15)}
.menu i{margin-right:12px;font-size:1.2rem}

/* Main layout */
.main{flex:1;padding:32px}

/* Topbar */
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
.profile{display:flex;align-items:center;gap:12px;cursor:pointer;transition:.3s}
.profile img{width:45px;height:45px;border-radius:50%;border:2px solid #1c57b2}
.profile span{font-weight:500}

/* Back button */
.back-btn{display:inline-block;margin-bottom:20px;padding:8px 16px;background:#1c57b2;color:white;border-radius:8px;text-decoration:none;font-weight:500;transition:.3s}
.back-btn:hover{background:#0e3c8c}

/* Tips grid */
.tips-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:22px}
.tip-card{position:relative;background:#fff;border-radius:14px;overflow:hidden;border:1px solid rgba(0,0,0,0.04);box-shadow:0 10px 26px rgba(6,24,64,0.06);cursor:pointer;transition:transform .28s,box-shadow .28s}
.tip-card:hover{transform:translateY(-8px);box-shadow:0 18px 34px rgba(6,24,64,0.12)}
.tip-media{height:150px;width:100%;object-fit:cover;display:block}
.tip-body{padding:16px 16px 18px}
.badge{display:inline-block;background:#e9f2ff;color:#004fb3;padding:6px 10px;border-radius:999px;font-weight:700;font-size:0.78rem;margin-bottom:8px}
.tip-title{font-size:1.05rem;color:#003d99;margin-bottom:8px;font-weight:700}
.tip-desc{font-size:.92rem;color:#394b6b;line-height:1.45}
.voice-icon{position:absolute;top:12px;right:12px;background:rgba(255,255,255,0.95);padding:8px;border-radius:50%;font-size:1.05rem;color:#0051c9;box-shadow:0 6px 18px rgba(0,0,0,0.06)}

/* Modal */
.modal-bg{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:999;animation:fadeIn .3s ease forwards}
.modal{background:white;padding:28px;border-radius:16px;width:90%;max-width:550px;position:relative;box-shadow:0 16px 36px rgba(0,0,0,0.25);animation:slideDown .3s ease forwards}
.modal h2{margin-bottom:16px;color:#1c57b2}
.modal p{margin-bottom:12px;font-size:14px;color:#555}
.modal p span{font-weight:500;color:#222}
.modal .close-btn{position:absolute;top:16px;right:16px;background:#ff4d4d;border:none;color:white;padding:6px 12px;border-radius:8px;font-weight:500;cursor:pointer;transition:.2s}
.modal .close-btn:hover{background:#e60000}
.modal button#stop-speech{margin-top:14px;padding:8px 16px;border:none;background:#3a8dff;color:white;border-radius:8px;font-weight:500;cursor:pointer;transition:.3s}
.modal button#stop-speech:hover{background:#0e3c8c}

/* Logout modal */
#logout-modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:999}
#logout-modal .modal{max-width:400px;text-align:center}
#logout-modal .modal button{margin:8px;padding:8px 16px;border:none;border-radius:8px;font-weight:500;cursor:pointer}
#logout-modal .modal button.confirm{background:#3a8dff;color:white}
#logout-modal .modal button.confirm:hover{background:#0e3c8c}
#logout-modal .modal button.cancel{background:#ff4d4d;color:white}
#logout-modal .modal button.cancel:hover{background:#e60000}

/* Animations */
@keyframes fadeIn{from{opacity:0;}to{opacity:1}}
@keyframes slideDown{from{transform:translateY(-20px);opacity:0}to{transform:translateY(0);opacity:1}}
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
      <img src="https://img.icons8.com/color/48/user-male-circle.png">
      <span><?php echo htmlspecialchars($first_name ?: "User"); ?></span>
    </div>
  </div>

  <a href="user_dashboard.php" class="back-btn">← HOME</a>
  <h1>🌿 Health Tips & Voice Assistant</h1>
  <div class="tips-grid" id="tipsGrid"></div>
</div>

<!-- Tip Modal -->
<div class="modal-bg" id="tipModal">
  <div class="modal">
    <button class="close-btn" id="tipClose">&times;</button>
    <h2 id="modalTitle">Title</h2>
    <p id="modalText">Description</p>
    <ul id="modalList"></ul>
    <button id="modalSpeak">Speak</button>
    <button id="modalStop">Stop</button>
  </div>
</div>

<!-- Logout confirmation modal -->
<div id="logout-modal">
  <div class="modal">
    <h2>Confirm Logout</h2>
    <p>Are you sure you want to logout?</p>
    <button class="confirm" id="confirm-logout">Yes</button>
    <button class="cancel" id="cancel-logout">No</button>
  </div>
</div>

<script>
/* Sidebar toggle */
document.getElementById('toggle-btn').onclick = () => {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
    document.querySelectorAll('.menu a span').forEach(span => {
        span.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
    });
};

/* Logout modal */
const logoutLink = document.getElementById('logout-link');
const logoutModal = document.getElementById('logout-modal');
logoutLink.onclick = (e) => { e.preventDefault(); logoutModal.style.display='flex'; }
document.getElementById('cancel-logout').onclick = ()=> logoutModal.style.display='none';
document.getElementById('confirm-logout').onclick = ()=> window.location='logout.php';

/* Health Tips Data */
const tips = [
  {title:"Sore Throat Relief",desc:"Gargle warm salt water, drink warm teas, use lozenges.",img:"https://images.unsplash.com/photo-1582719478187-7baf0a3f9fef",link:"https://www.mayoclinic.org/diseases-conditions/sore-throat/symptoms-causes/syc-20351635"},
  {title:"Stay Hydrated",desc:"Drink water regularly, eat water-rich foods.",img:"https://images.unsplash.com/photo-1555949963-aa79dcee981d",link:"https://www.cdc.gov/healthywater/drinking/nutrition/index.html"},
  {title:"Manage Stress",desc:"Try box breathing, take walks, write gratitude lists.",img:"https://images.unsplash.com/photo-1507525428034-b723cf961d3e",link:"https://www.apa.org/topics/stress/tips"},
  {title:"Headache Relief",desc:"Drink water, rest eyes, use cold compress, avoid skipping meals.",img:"https://images.unsplash.com/photo-1601758123927-19621a23f2b1",link:"https://www.mayoclinic.org/diseases-conditions/headache/symptoms-causes/syc-20353937"},
  {title:"Improve Sleep Quality",desc:"Stick to schedule, avoid screens before bed, keep room dark.",img:"https://images.unsplash.com/photo-1517685352821-8bfc47c3d8ee",link:"https://www.sleepfoundation.org/sleep-hygiene/healthy-sleep-tips"},
  {title:"Stay Active",desc:"30 mins exercise daily, mix cardio/strength/flexibility.",img:"https://images.unsplash.com/photo-1554284126-1e4e2b2b0564",link:"https://www.who.int/news-room/fact-sheets/detail/physical-activity"},
  {title:"Eat a Balanced Diet",desc:"Fruits, vegetables, proteins, limit sugar and processed foods.",img:"https://images.unsplash.com/photo-1504674900247-0877df9cc836",link:"https://www.healthline.com/nutrition/healthy-eating-tips"},
  {title:"Protect Your Eyes",desc:"Follow 20-20-20 rule, proper lighting, regular eye exams.",img:"https://images.unsplash.com/photo-1533670800121-8bfc47c3d8ee",link:"https://www.aao.org/eye-health/tips-prevention/computer-usage"},
  {title:"Limit Sugary Drinks",desc:"Replace soda and sweetened beverages with water or unsweetened teas.",img:"https://images.unsplash.com/photo-1576765607924-d5b4ddd34b1b",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#1"},
{title:"Eat Nuts & Seeds",desc:"Include a handful of nuts or seeds daily for nutritious fats and fiber.",img:"https://images.unsplash.com/photo-1509042239860-f550ce710b93",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#2"},
{title:"Avoid Ultra‑Processed Foods",desc:"Choose whole foods over highly processed ones with many additives.",img:"https://images.unsplash.com/photo-1523983302971-5d9bfb5c3d14",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#3"},
{title:"Coffee in Moderation",desc:"Enjoy 3‑4 cups of coffee per day, but avoid excess caffeine.",img:"https://images.unsplash.com/photo-1511920170033-f8396924c348",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#4"},
{title:"Eat Fatty Fish",desc:"Include salmon, mackerel or sardines for omega‑3 benefits.",img:"https://images.unsplash.com/photo-1551218808-94e220e084d2",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#5"},
{title:"Feed Your Gut Bacteria",desc:"Eat fermented foods and plenty of fiber for gut health.",img:"https://images.unsplash.com/photo-1523983302971-5d9bfb5c3d14",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#7"},
{title:"Don’t Eat Heavily Charred Meats",desc:"Avoid overcooking meats until charred—it may reduce health risks.",img:"https://images.unsplash.com/photo-1558021212-5d79b5d8ecec",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#9"},
{title:"Avoid Bright Lights Before Bed",desc:"Reduce screen time and blue light exposure to improve sleep.",img:"https://images.unsplash.com/photo-1491933386877-c3b4fa5f27ec",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#10"},
{title:"Eat a Variety of Fruits & Veggies",desc:"Choose many colors and types of produce for nutrient diversity.",img:"https://images.unsplash.com/photo-1506806732259-39c2d0268443",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#1"},
{title:"Consume Less Salt and Sugar",desc:"Aim to limit added sugars and sodium in your diet.",img:"https://images.unsplash.com/photo-1556910103-1c63a519594a",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#2"},
{title:"Reduce Harmful Fats",desc:"Replace saturated/trans‑fats with unsaturated fats like olive or avocado.",img:"https://images.unsplash.com/photo-1506084868230-bb9d95c24759",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#3"},
{title:"Avoid Harmful Use of Alcohol",desc:"Limit alcohol consumption to protect your liver and overall health.",img:"https://images.unsplash.com/photo-1514679720735-8373008c3471",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#4"},
{title:"Don’t Smoke",desc:"Avoid tobacco use—there is no safe level of smoking.",img:"https://images.unsplash.com/photo-1508051123996-69f8caf4891",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#5"},
{title:"Check Blood Pressure Regularly",desc:"Monitor your blood pressure—uncontrolled hypertension is a ‘silent killer’.",img:"https://images.unsplash.com/photo-1576765607924-d5b4ddd34b1b",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#7"},
{title:"Be Physically Active",desc:"Aim for at least 150 minutes of moderate activity per week.",img:"https://images.unsplash.com/photo-1500530855697-b586d89ba3ee",link:"https://www.who.int/news‑room/feature‑stories/detail/20‑health‑tips‑for‑2020#6"},
{title:"Eat Whole Grains",desc:"Choose whole‑grain breads, oats and cereals instead of refined options.",img:"https://images.unsplash.com/photo-1490645935967-10de6ba17061",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips"},
{title:"Get Quality Sleep Every Night",desc:"Aim for 7‑8 hours, and maintain a bedtime routine.",img:"https://images.unsplash.com/photo-1517841905240-472988babdf9",link:"https://www.ucsfhealth.org/education/tips-for-staying-healthy#sleep"},
{title:"Manage Portions",desc:"Serve smaller portions and avoid eating while distracted.",img:"https://images.unsplash.com/photo-1504754524776-8f4f37790ca0",link:"https://www.niddk.nih.gov/health-information/weight-management/healthy-eating-physical-activity-for-life/health-tips-for-adults#portion"},
{title:"Avoid Ultra‑processed Snacks",desc:"Limit chips, cookies, and other snacks that are highly processed.",img:"https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#3"},
{title:"Stay Socially Connected",desc:"Maintain relationships and social support for mental health.",img:"https://images.unsplash.com/photo-1524504388940-b1c1722653e1",link:"https://www.unclenoir.org/news/2021/30-days-of-wellness/"},
{title:"Practice Gratitude",desc:"Writing down what you’re thankful for helps reduce stress.",img:"https://images.unsplash.com/photo-1504384308090-c894fdcc538d",link:"https://www.mayoclinichealthsystem.org/hometown-health/speaking-of-health/12-healthy-habits-for-families#12"},
{title:"Take Breaks from Screens",desc:"Give your eyes and mind a rest by limiting screen time.",img:"https://images.unsplash.com/photo-1551882547-5f4205d3f481",link:"https://www.unclenoir.org/news/2021/30-days-of-wellness/"},
{title:"Try New Healthy Food",desc:"Expand your diet by sampling new healthy foods or recipes.",img:"https://images.unsplash.com/photo-1504674900247-0877df9cc836",link:"https://www.unclenoir.org/news/2021/30-days-of-wellness/"},
{title:"Declutter Your Space for Mental Wellness",desc:"A cleaner environment can reduce stress and improve focus.",img:"https://images.unsplash.com/photo-1493666438817-866a91353ca9",link:"https://www.unclenoir.org/news/2021/30-days-of-wellness/"},
{title:"Eat Fish and Omega‑3s",desc:"Fish rich in omega‑3 (like salmon) support heart & brain health.",img:"https://images.unsplash.com/photo-1551218808-94e220e084d2",link:"https://www.healthline.com/nutrition/27-health-and-nutrition-tips#5"},
{title:"Mind Your Posture",desc:"Keep your back straight and shoulders relaxed when sitting or standing.",img:"https://images.unsplash.com/photo-1555685812-4b943f89a353",link:"https://www.physiciansallianceofconnecticut.com/blog/health-tips-for-women-you-can-follow-at-home/"},
{title:"Strength & Flexibility",desc:"Include stretching and strength exercises, not just cardio.",img:"https://images.unsplash.com/photo-1571019613454-1cb2f99b2b8e",link:"https://www.mayoclinichealthsystem.org/hometown-health/speaking-of-health/12-healthy-habits-for-families#7"},
{title:"Eat Mindfully",desc:"Pay attention to your hunger cues and enjoy your food slowly.",img:"https://images.unsplash.com/photo-1508154048109-de555266b07c",link:"https://www.eatingwell.com/article/7868551-things-you-should-do-every-day-for-better-health/"},
{title:"Limit Caffeine Late in Day",desc:"Avoid caffeine after mid‑afternoon to promote better sleep.",img:"https://images.unsplash.com/photo-1511920170033-f8396924c348",link:"https://www.medstarhealth.org/blog/10-tips-to-keep-your-family-healthy-while-at-home#3"},
{title:"Regular Checkups Matter",desc:"Schedule yearly check‑ups and screenings for early detection.",img:"https://images.unsplash.com/photo-1580281657525-94078b693d55",link:"https://www.unclenoir.org/news/2021/30-days-of-wellness/"},
{title:"Stay Outside & Get Fresh Air",desc:"Spend time outdoors to boost mood and vitamin D.",img:"https://images.unsplash.com/photo-1500530855697-b586d89ba3ee",link:"https://www.medstarhealth.org/blog/10-tips-to-keep-your-family-healthy-while-at-home#1"},
{title:"Practice Deep Breathing",desc:"Use box‑breathing or other techniques to calm the nervous system.",img:"https://images.unsplash.com/photo-1507525428034-b723cf961d3e",link:"https://www.apa.org/topics/stress/tips"},
{title:"Daily Movement Over Sedentary",desc:"Avoid long periods of sitting — break up with short walks.",img:"https://images.unsplash.com/photo-1554284126-1e4e2b2b0564",link:"https://www.fairbanks.indianapolis.iu.edu/doc/10‑Tips‑Healthy‑Lifestyle.pdf#6"},
{title:"Keep a Food & Mood Journal",desc:"Track what you eat and how you feel to detect patterns.",img:"https://images.unsplash.com/photo-1515169067865-5387d50aab2d",link:"https://www.niddk.nih.gov/health‑information/weight‑management/healthy‑eating-physical-activity-for‑life/health-tips-for-adults#behavior"},
{title:"Create a Supportive Sleep Environment",desc:"Dark, cool room free of screens improves sleep quality.",img:"https://images.unsplash.com/photo-1517841905240-472988babdf9",link:"https://www.sleepfoundation.org/sleep-hygiene/healthy-sleep-tips"},
{title:"Use Sunscreen & Protect Skin",desc:"Apply broad‑spectrum SPF and avoid peak sun hours for skin health.",img:"https://images.unsplash.com/photo-1517511620798-cec17d428bc0",link:"https://www.ucsfhealth.org/education/tips-for-staying-healthy#sun"},
{title:"Check Your Posture While Using Devices",desc:"Keep screen at eye level to prevent neck strain and fatigue.",img:"https://images.unsplash.com/photo-1554387012-7e2239bf5ab0",link:"https://www.physiciansallianceofconnecticut.com/blog/health-tips-for-women-you-can-follow-at-home/"},
{title:"Maintain Oral Hygiene",desc:"Brush and floss daily — oral health links to overall health.",img:"https://images.unsplash.com/photo-1588776814546-61b41b7dfe3c",link:"https://www.ucsfhealth.org/education/tips-for-staying-healthy#dental"},
{title:"Practice Safe Movement & Injury Prevention",desc:"Wear helmets, seatbelts; use safe lifting practices for everyday safety.",img:"https://images.unsplash.com/photo-1576765607924-d5b4ddd34b1b",link:"https://www.ucsfhealth.org/education/tips-for-staying-healthy#safety"}

];

/* Render tips */
const tipsGrid = document.getElementById('tipsGrid');
tips.forEach(t => {
    const card = document.createElement('div');
    card.className='tip-card';
    card.innerHTML=`
      <img class="tip-media" src="${t.img}?auto=format&fit=crop&w=800&q=60">
      <div class="tip-body">
        <div class="badge">Tip</div>
        <div class="tip-title">${t.title}</div>
        <div class="tip-desc">${t.desc}</div>
      </div>
      <div class="voice-icon"><i class="fa-solid fa-volume-high"></i></div>`;
    card.onclick=()=>openTipModal(t);
    tipsGrid.appendChild(card);
});

/* Tip Modal functionality */
const tipModal = document.getElementById('tipModal');
const tipClose = document.getElementById('tipClose');
const modalTitle = document.getElementById('modalTitle');
const modalText = document.getElementById('modalText');
const modalList = document.getElementById('modalList');
const modalSpeak = document.getElementById('modalSpeak');
const modalStop = document.getElementById('modalStop');

let currentUtterance = null;

function openTipModal(t){
    modalTitle.textContent = t.title;
    modalText.innerHTML = t.desc + `<br><a href="${t.link}" target="_blank">Learn more</a>`;
    modalList.innerHTML='';
    tipModal.style.display='flex';
    speakText(`${t.title}. ${t.desc}`);
}

tipClose.onclick = ()=>{tipModal.style.display='none'; cancelSpeech();}
modalStop.onclick = ()=>cancelSpeech();
modalSpeak.onclick = ()=>speakText(modalTitle.textContent + '. ' + modalText.textContent);

function speakText(txt){
    cancelSpeech();
    const u = new SpeechSynthesisUtterance(txt);
    u.lang='en-US';
    speechSynthesis.speak(u);
    currentUtterance = u;
}
function cancelSpeech(){speechSynthesis.cancel();currentUtterance=null;}
</script>
</body>
</html>
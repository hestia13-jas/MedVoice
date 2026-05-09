<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Medvoice – Better Health</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0077cc;
      --secondary: #0051c9;
      --accent: #0dcaf0;
      --text-dark: #1a1a1a;
      --muted: #6c757d;
      --bg-light: #f9fafc;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
    }

    body {
      font-family: "Poppins", sans-serif;
      background-color: #fff;
      color: var(--text-dark);
      scroll-behavior: smooth;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* ============ TOP BAR ============ */
    .top-bar {
      background: linear-gradient(90deg, var(--secondary), var(--primary));
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 80px;
      font-size: 14px;
    }

    .top-bar .left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .top-bar i {
      margin-right: 5px;
    }

    .top-bar .social-icons a {
      color: #fff;
      text-decoration: none;
      margin-left: 12px;
      transition: 0.3s;
    }

    .top-bar .social-icons a:hover {
      color: var(--accent);
    }

    /* ============ HEADER NAVIGATION ============ */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 20px 80px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 1.2rem;
      color: var(--primary);
    }

    .logo img {
      width: 35px;
      height: 35px;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 30px;
    }

    nav a {
      text-decoration: none;
      color: var(--text-dark);
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: var(--primary);
    }

    .quote-btn {
      background:  var(--accent)  ;
      color: #fff;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
      margin-right: 10px;
    }

    .quote-btn:hover {
      opacity: 0.9;
    }

    /* ============ HERO SECTION ============ */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 80px;
      background: var(--bg-light);
      flex-wrap: wrap;
    }

    .hero-text {
      flex: 1;
      min-width: 300px;
    }

    .hero-text h1 {
      font-size: 2.8rem;
      line-height: 1.3;
      color: var(--secondary);
    }

    .hero-text h1 span {
      color: var(--text-dark);
    }

    .hero-text p {
      color: var(--muted);
      margin: 20px 0 30px;
      max-width: 500px;
    }

    .hero-text .btn {
      background: linear-gradient(90deg, var(--secondary), var(--accent));
      color: #fff;
      padding: 12px 26px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .hero-text .btn:hover {
      opacity: 0.9;
    }

    .hero-image {
      flex: 1;
      text-align: right;
      position: relative;
      min-width: 300px;
    }

    .hero-image img {
  width: 90%;
  max-width: 500px;
  border-radius: 50%;
  position: relative;
  z-index: 2;
  mix-blend-mode: multiply; /* softens solid backgrounds */
  background: none;
}
    .hero-image::before {
      content: "";
      position: absolute;
      top: 50%;
      right: 8%;
      width: 420px;
      height: 420px;
      background: linear-gradient(135deg, var(--accent), var(--secondary));
      border-radius: 50% 40% 60% 50% / 50% 40% 60% 50%;
      transform: translateY(-50%);
      z-index: 1;
    }

    /* ============ FOOTER ============ */
    footer {
      background: #f3f3f3;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: var(--muted);
      margin-top: auto;
    }

    @media (max-width: 992px) {
      header, .top-bar {
        padding: 10px 30px;
      }
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 60px 30px;
      }
      .hero-text {
        margin-bottom: 40px;
      }
      .hero-image img {
        width: 80%;
        margin-right: 1050px;
      }
      .hero-image::before {
        right: 50%;
        transform: translate(50%, -50%);
      }
    }

    .hero-image img {
  filter: brightness(1.1) saturate(0.9); 
}
.auth-buttons {
  display: flex;
  gap: 10px;
}

.auth-buttons .quote-btn {
  margin-right: 0;
}

 #speakButton {
      background: linear-gradient(90deg, #0051c9, #0077ff);
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 14px 40px;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(0, 81, 201, 0.3);
    }

    #speakButton:hover {
      background: linear-gradient(90deg, #0041a8, #0067e0);
      transform: scale(1.05);
    }

    #mic-icon {
      width: 22px;
      height: 22px;
      filter: brightness(0) invert(1);
    }

    p.status {
      margin-top: 20px;
      font-size: 16px;
      color: #555;
    }

  </style>
</head>
<body>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="left">
      <span><i>📧</i> medvoice@help.ph</span>
      <span><i>📞</i> +8 12 3456897</span>
    </div>
    <div class="social-icons">
     
    </div>
  </div>

  <main>
    <!-- Header -->
    <header>
      <div class="logo">
        <img src="logo.png" alt="Mecare Logo">
        MedVoice
      </div>
      <nav>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="aboutus.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
        </ul>
      </nav>
      <div class="auth-buttons">
  <a href="login.php" class="quote-btn">Log in</a>
  <a href="signup.php" class="quote-btn">Sign Up</a>
</div>

    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
      <div class="hero-text">
        <h1>MedVoice, <span>your voice in healthcare</span></h1>
        <p>Speak your needs, we listen</p>
        <button id="speakButton">
    Speak Here
  </button>
  <p id="statusText">Press the button to start speaking.</p>

  <script>
    // Change to true if logged in
    const isLoggedIn = false;

    const speakButton = document.getElementById('speakButton');
    const statusText = document.getElementById('statusText');

    // Only create SpeechRecognition if logged in
    let recognition = null;
    if (isLoggedIn) {
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      if (SpeechRecognition) recognition = new SpeechRecognition();
    }

    speakButton.addEventListener('click', () => {
      if (!isLoggedIn) {
        // Only speak, no microphone, no warning
        const msg = new SpeechSynthesisUtterance("You must log in first");
        msg.lang = "en-US";
        msg.pitch = 1;
        msg.rate = 1;
        window.speechSynthesis.speak(msg);
        statusText.textContent = "You must log in first.";
        return;
      }

      // Start listening (only if logged in)
      if (recognition) {
        recognition.start();
        statusText.textContent = " Listening...";
        window.speechSynthesis.speak(new SpeechSynthesisUtterance("Listening..."));
      } else {
        statusText.textContent = "Speech recognition not supported.";
      }
    });

    if (recognition) {
      recognition.onresult = (event) => {
        const transcript = event.results[0][0].transcript;
        statusText.textContent = `You said: "${transcript}"`;
      };
    }
  </script>
      </div>
      
    </section>
  </main>

  <footer>
    © 2025 Mecare. All rights reserved.
  </footer>

</body>
</html>

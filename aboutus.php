<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us – MediVoice</title>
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

    body {
      font-family: "Poppins", sans-serif;
      background-color: #fff;
      color: var(--text-dark);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      scroll-behavior: smooth;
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

    .top-bar .social-icons a {
      color: #fff;
      text-decoration: none;
      margin-left: 12px;
      transition: 0.3s;
    }

    .top-bar .social-icons a:hover {
      color: var(--accent);
    }

    /* ============ HEADER ============ */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 20px 80px; /* SAME as home page */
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

    .auth-buttons {
      display: flex;
      gap: 10px;
    }

    .quote-btn {
      background: var(--accent);
      color: #fff;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .quote-btn:hover {
      opacity: 0.9;
    }

    /* ============ ABOUT SECTION ============ */
    .about-section {
      background-color: var(--bg-light);
      padding: 80px 80px;
    }

    .about-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 60px;
      flex-wrap: wrap;
    }

    .about-text {
      flex: 1;
      min-width: 320px;
    }

    .about-text h2 {
      font-size: 2rem;
      color: var(--secondary);
      margin-bottom: 10px;
    }

    .about-text h3 {
      font-size: 1.3rem;
      color: var(--text-dark);
      margin-bottom: 20px;
    }

    .about-text p {
      color: var(--muted);
      line-height: 1.7;
      margin-bottom: 15px;
    }

    .mission-vision {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      margin: 30px 0;
    }

    .mission, .vision {
      flex: 1;
      min-width: 280px;
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .mission h4, .vision h4 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .offer {
      margin-top: 20px;
    }

    .offer h4 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .offer ul {
      list-style: none;
      padding-left: 0;
    }

    .offer li {
      margin-bottom: 10px;
      color: var(--text-dark);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .about-image {
      flex: 1;
      text-align: center;
      min-width: 280px;
    }

    .about-image img {
      max-width: 380px;
      width: 100%;
      border-radius: 20px;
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

    /* ============ RESPONSIVE ============ */
    @media (max-width: 992px) {
      header, .top-bar {
        padding: 10px 30px;
      }

      .about-section {
        padding: 60px 30px;
        text-align: center;
      }

      .about-container {
        flex-direction: column;
      }

      .about-image img {
        margin-top: 30px;
        max-width: 300px;
      }
    }
  </style>
</head>

<body>
  <!-- Top Bar -->
  <div class="top-bar">
    <div class="left">
      <span>📧 medvoice@help.ph</span>
      <span>📞 +8 12 3456897</span>
    </div>
   
  </div>

  <!-- Header -->
  <header>
    <div class="logo">
      <img src="logo.png" alt="MediVoice Logo">
      MedVoice
    </div>
    <nav>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
      </ul>
    </nav>
    <div class="auth-buttons">
      <a href="login.php" class="quote-btn">Log in</a>
  <a href="signup.php" class="quote-btn">Sign Up</a>
    </div>
  </header>

  <!-- About Section -->
  <main>
    <section id="about" class="about-section">
      <div class="about-container">
        <div class="about-text">
          <h2>About Us</h2>
          <h3>Your Voice. Your Health. Our Priority.</h3>
          <p>
            At <strong>MedVoice</strong>, we believe healthcare should be as simple as speaking up.
            Our innovative <strong>voice-assisted health platform</strong> empowers users to access
            medical guidance, health tips, and essential healthcare services through natural speech —
            no complex navigation or typing required.
          </p>
          <p>
            Designed to unite <strong>technology and compassion</strong>, MedVoice assists patients,
            caregivers, and healthcare providers by making digital health support more
            <strong>accessible, intelligent, and human-centered</strong>.
          </p>

          <div class="mission-vision">
            <div class="mission">
              <h4> Our Mission</h4>
              <p>
                To create a voice-driven digital health platform that delivers reliable medical
                assistance, promotes awareness, and improves accessibility for everyone — anytime,
                anywhere.
              </p>
            </div>
            <div class="vision">
              <h4> Our Vision</h4>
              <p>
                A world where <strong>speaking</strong> is all it takes to receive trusted healthcare
                support — empowering people to take control of their well-being through innovation
                and empathy.
              </p>
            </div>
          </div>

          <div class="offer">
            <h4> What We Offer</h4>
            <ul>
              <li> <strong>Voice-Powered Assistance</strong> – Interact naturally to get answers fast.</li>
              <li> <strong>Reliable Health Resources</strong> – Access credible and updated information.</li>
              <li> <strong>Privacy-First Design</strong> – Your data stays protected and secure.</li>
              <li> <strong>24/7 Accessibility</strong> – Get help when you need it, wherever you are.</li>
            </ul>
          </div>
        </div>
        <div class="about-image">
          <img src="https://cdn-icons-png.flaticon.com/512/3209/3209265.png" alt="About MediVoice">
        </div>
      </div>
    </section>
  </main>

  <footer>
    © 2025 MedVoice. All rights reserved.
  </footer>
</body>
</html>

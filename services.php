<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Services – MediVoice</title>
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

    /* ===== TOP BAR ===== */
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

    /* ===== HEADER ===== */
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

    /* ===== SERVICES SECTION ===== */
    .services-section {
      background-color: var(--bg-light);
      padding: 80px 80px;
      text-align: center;
    }

    .services-section h2 {
      font-size: 2rem;
      color: var(--secondary);
      margin-bottom: 10px;
    }

    .services-section h3 {
      font-size: 1.3rem;
      color: var(--text-dark);
      margin-bottom: 40px;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      justify-content: center;
      align-items: stretch;
    }

    .service-card {
      background: #fff;
      padding: 30px 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .service-card img {
      width: 80px;
      height: 80px;
      margin-bottom: 20px;
    }

    .service-card h4 {
      color: var(--primary);
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .service-card p {
      color: var(--muted);
      font-size: 0.95rem;
      line-height: 1.6;
    }

    /* ===== FOOTER ===== */
    footer {
      background: #f3f3f3;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: var(--muted);
      margin-top: auto;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
      header, .top-bar {
        padding: 10px 30px;
      }

      .services-section {
        padding: 60px 30px;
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

  <!-- Services Section -->
  <main>
    <section id="services" class="services-section">
      <h2>Our Services</h2>
      <h3>Empowering You with Smart Health Tools</h3>

      <div class="services-grid">
        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1534/1534986.png" alt="Clinic Finder">
          <h4>Clinic Finder</h4>
          <p>Locate nearby clinics and healthcare facilities instantly using our intelligent voice-enabled search.</p>
        </div>

        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/2966/2966484.png" alt="Symptoms Checker">
          <h4>Symptoms Checker</h4>
          <p>Describe your symptoms and receive quick, accurate insights to help you understand possible conditions.</p>
        </div>

        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/2967/2967651.png" alt="Health Tips">
          <h4>Health Tips</h4>
          <p>Stay informed with daily wellness and preventive care tips designed by medical professionals.</p>
        </div>

        <div class="service-card">
          <img src="https://cdn-icons-png.flaticon.com/512/484/484582.png" alt="Emergency Contacts">
          <h4>Emergency Contacts</h4>
          <p>Access local emergency hotlines and medical assistance numbers anytime, anywhere with just a tap.</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    © 2025 MedVoice. All rights reserved.
  </footer>
</body>
</html>

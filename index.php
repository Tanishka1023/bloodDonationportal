<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="description" content="Join LifeSaver - A blood donation portal to connect donors and save lives.">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LifeSaver - Blood Donation Portal</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff8f8;
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header Banner */
    .header-banner {
      background: linear-gradient(90deg, #b71c1c, #8e0e0e);
      color: white;
      text-align: center;
      padding: 25px 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.25);
    }
    .header-banner h1 {
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 8px;
    }
    .header-banner p {
      font-size: 1.1rem;
      color: #ffcccc;
    }

    /* Navigation Bar */
    nav {
      background: linear-gradient(90deg, #060101, #fff5f5);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 25px;
      padding: 14px 20px;
      flex-wrap: wrap;
    }

    nav ul li {
      position: relative;
    }

    nav ul li a {
      text-decoration: none;
      color: white;
      font-weight: 600;
      padding: 10px 16px;
      border-radius: 8px;
      transition: all 0.3s ease;
      display: block;
    }

    nav ul li a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateY(-2px) scale(1.05);
    }

    nav ul li a.active {
      background-color: white;
      color: #b71c1c;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    /* Dropdown Styles */
    nav ul li ul {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: white;
      min-width: 180px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      border-radius: 6px;
      overflow: hidden;
      z-index: 1000;
    }

    nav ul li ul li a {
      color: #b71c1c;
      padding: 10px 14px;
      border-bottom: 1px solid #eee;
      border-radius: 0;
    }

    nav ul li ul li a:hover {
      background: #f8d7da;
      transform: none;
    }

    nav ul li:hover > ul {
      display: block;
    }

    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
        gap: 12px;
      }
      nav ul li ul {
        position: static;
        box-shadow: none;
        background: transparent;
      }
      nav ul li ul li a {
        background: #fff;
      }
    }

    /* Blood Donation Poster Section */
    .poster-section {
      display: flex;
      justify-content: space-between;
      align-items: stretch;
      flex-wrap: wrap;
      background: white;
      margin: 50px auto;
      max-width: 1200px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      padding: 30px;
    }

    .poster-content {
      flex: 1;
      padding: 25px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .poster-content h2 {
      color: #b71c1c;
      font-size: 2.5rem;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .poster-content h3 {
      background-color: #b71c1c;
      color: white;
      padding: 10px 16px;
      border-radius: 6px;
      display: inline-block;
      margin-bottom: 20px;
      font-size: 1.2rem;
    }

    .poster-content p {
      font-size: 1rem;
      color: #333;
      margin-bottom: 20px;
      line-height: 1.5;
    }

    .event-date, .event-location {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      font-weight: bold;
      color: #b71c1c;
    }

    .event-date span, .event-location span {
      margin-left: 8px;
      font-size: 1rem;
      color: #333;
      font-weight: normal;
    }

    /* Learn More Button (auto-size) */
    .learn-btn {
      background-color: #b71c1c;
      color: white;
      border: none;
      padding: 4px 8px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 0.9rem;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s ease;
    }

    .learn-btn:hover {
      background-color: #a11b1b;
    }

    .quote {
      margin-top: 25px;
      font-style: italic;
      color: #555;
      font-size: 1rem;
    }

    .poster-image {
      flex: 1;
      text-align: center;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .poster-image img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
    }

    @media (max-width: 768px) {
      .poster-section {
        flex-direction: column;
        text-align: center;
      }
      .poster-content, .poster-image {
        padding: 15px;
      }
      .poster-content h2 {
        font-size: 2rem;
      }
    }

    /* Footer Styles */
    footer {
      background-color: #1a1a1a;
      color: #ddd;
      padding: 50px 20px 20px;
      margin-top: auto;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
    }

    .footer-column {
      flex: 1;
      min-width: 220px;
    }

    .footer-column h4 {
      font-size: 1.2rem;
      margin-bottom: 18px;
      border-bottom: 2px solid #b71c1c;
      padding-bottom: 6px;
      color: white;
    }

    .footer-column h4 a {
      color: white;       /* ✅ Force Camp Management link white */
      text-decoration: none;
    }

    .footer-column h4 a:hover {
      color: #ffcccc;     /* Light red hover */
    }

    .footer-column ul {
      list-style: none;
    }

    .footer-column ul li {
      margin-bottom: 12px;
    }

    .footer-column ul li a {
      text-decoration: none;
      color: #bbb;
      transition: color 0.3s;
    }

    .footer-column ul li a:hover {
      color: #fff;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 20px;
      font-size: 0.9rem;
      color: #777;
      border-top: 1px solid #333;
      margin-top: 30px;
    }

    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  <!-- Header Banner -->
  <div class="header-banner">
    <h1>LifeSaver Blood Donation Portal</h1>
    <p>Your one-stop portal for blood donation services. Join, connect, and save lives today.</p>
  </div>

  <!-- Navigation -->
  <nav>
    <ul>
      <li><a href="home.php" class="active">Home</a></li>
      <li>
        <a href="#">Donor</a>
        <ul>
          <li><a href="data.php">Registration</a></li>
        </ul>
      </li>
      <li>
        <a href="#">Donor Wellness Tracker</a>
        <ul>
          <li><a href="hemoglobin.php">Hemoglobin</a></li>
          <li><a href="TTIup.php">TTI</a></li>
          <li><a href="eligibility.php">Eligibility</a></li>
        </ul>
      </li>
    
      <li>
        <a href="#">Contact / Help</a>
        <ul>
          <li><a href="faq.php">FAQ</a></li>
          <li><a href="emergency.php">Emergency Helpline and address</a></li>
        </ul>
      </li>
      <li><a href="mis_report.php">MIS Report</a></li>
      <li>
        <a href="apher.php">Apheresis Panel</a>
       
      </li>
    </ul>
  </nav>

  <!-- Blood Donation Poster Section -->
  <div class="poster-section">
    <div class="poster-content">
      <h2>BLOOD DONATION</h2>
      <h3>LET'S BE THE LIFESAVERS</h3>
      <p>When you give blood, you make a real difference in people’s lives. Blood transfusions help people suffering from serious medical conditions and emergencies.</p>

      <div class="event-date">
        📅 Availability: <span>24/7</span>
      </div>
      <div class="event-location">
        📍 Location: <span>Tara Hospital, Islampur</span>
      </div>

      <!-- Learn More Button -->
      <a href="#" class="learn-btn">LEARN MORE</a>

      <div class="quote">
        "Your one pint of blood can give someone a lifetime."
      </div>
    </div>

    <div class="poster-image">
      <img src="mainpageimg.jpg" alt="Blood Donation">
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div class="footer-column">
        <h4><a href="camp.php">Camp Management</a></h4>
          <ul>
            <li><a href="http://localhost/bloodbank/health.php">Health and preparation tips</a></li>
            <li><a href="http://localhost/bloodbank/biometric.php">Biometric Learning</a></li>
          </ul>
      </div>
      <div class="footer-column">
        <h4>Services</h4>
        <ul>
          <li><a href="tti.php">TTI Screening Reports</a></li>
          <li><a href="realtime.php">Real-Time Inventory Tracking System</a></li>
         
        </ul>
      </div>
      <div class="footer-column">
        <h4>More</h4>
        <ul>
          <li><a href="aware.php">Awareness</a></li>
          <li><a href="journey.php">Journey</a></li>
          <li><a href="achievements.php">Achievement</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 LifeSaver Portal. All Rights Reserved.
    </div>
  </footer>

  <script>
    // Highlight clicked navigation item
    const navLinks = document.querySelectorAll('nav > ul > li > a');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        navLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      });
    });
  </script>

</body>
</html>

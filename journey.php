<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Blood Donation Journey</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    /* Reset & Base Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #240332 0%, #c62828 100%);
      color: #fff;
      overflow-x: hidden;
      min-height: 100vh;
      position: relative;
    }

    body::after {
      content: "";
      position: fixed;
      top: 10%;
      right: -40px;
      width: 200px;
      height: 200px;
      background: radial-gradient(ellipse at center, #ff1744 20%, transparent 70%);
      opacity: 0.05;
      transform: rotate(-45deg);
      z-index: 0;
      animation: pulseDrop 6s infinite ease-in-out;
    }

    @keyframes pulseDrop {
      0%, 100% { transform: rotate(-45deg) scale(1); opacity: 0.05; }
      50% { transform: rotate(-45deg) scale(1.2); opacity: 0.1; }
    }

    header {
      position: sticky;
      top: 0;
      z-index: 10;
      text-align: center;
      padding: 4rem 1rem 2rem;
      background: linear-gradient(to right, #9879a5, #ff1744);
      color: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    header h1 {
      font-size: 2.8rem;
      font-weight: 700;
      color: #fff;
      text-shadow: 0 0 8px rgba(255, 23, 68, 0.6);
      animation: fadeIn 1s ease-out;
      position: relative;
    }

    header h1::after {
      content: "";
      display: block;
      width: 80px;
      height: 4px;
      background-color: #ffebee;
      margin: 0.5rem auto 0;
      border-radius: 2px;
      animation: grow 1s ease-out forwards;
    }

    header p {
      font-size: 1.2rem;
      margin-top: 1rem;
      color: #ffeaea;
      animation: fadeIn 1.5s ease-out;
    }

    .timeline {
      max-width: 960px;
      margin: 0 auto;
      padding: 3rem 1rem;
      position: relative;
    }

    .timeline::before {
      content: "";
      position: absolute;
      top: 0;
      left: 28px;
      width: 4px;
      height: 100%;
      background: linear-gradient(to bottom, #ff1744, #ff8a80);
      z-index: 0;
      border-radius: 2px;
    }

    .timeline-item {
      position: relative;
      background-color: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1.5rem 2rem;
      margin: 2rem 0;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.8s ease-out forwards;
      opacity: 0;
      transform: translateY(40px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .timeline-item:hover {
      transform: translateY(10px);
      box-shadow: 0 6px 30px rgba(255, 82, 82, 0.5);
    }

    .timeline-item::after {
      content: "";
      position: absolute;
      bottom: -1rem;
      left: 2rem;
      height: 2px;
      width: 100px;
      background: linear-gradient(to right, #240332, transparent);
      opacity: 0.3;
    }

    .timeline-item .year {
      position: absolute;
      left: -80px;
      top: 50%;
      transform: translateY(-50%);
      background: #ff1744;
      color: #fff;
      font-weight: bold;
      font-size: 1rem;
      padding: 0.4rem 0.8rem;
      border-radius: 20px;
      box-shadow: 0 0 10px rgba(255, 23, 68, 0.5);
      z-index: 1;
      animation: fadeIn 1s ease forwards;
    }

    .timeline-item h2 {
      font-size: 1.4rem;
      color: #ffebee;
      font-weight: 600;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .timeline-item p {
      font-size: 1rem;
      color: #f1f1f1;
      line-height: 1.6;
      margin-bottom: 0.4rem;
    }

    footer {
      text-align: center;
      padding: 2rem 1rem;
      background-color: rgba(0, 0, 0, 0.3);
      font-size: 0.9rem;
      color: #ccc;
      margin-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    #backToTop {
      position: fixed;
      bottom: 30px;
      right: 30px;
      padding: 10px 14px;
      font-size: 20px;
      border: none;
      background-color: #240332;
      color: white;
      border-radius: 50%;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      display: none;
      z-index: 999;
      transition: background-color 0.3s;
    }

    #backToTop:hover {
      background-color: #ff5252;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes grow {
      0% { width: 0; }
      100% { width: 80px; }
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 2rem;
      }

      header p {
        font-size: 1rem;
      }

      .timeline::before {
        left: 15px;
      }

      .timeline-item {
        padding: 1rem;
        margin-left: 2.5rem;
      }

      .timeline-item .year {
        left: -55px;
        font-size: 0.85rem;
        padding: 0.3rem 0.6rem;
      }
    
      
    }
    
  </style>
</head>
<body>
  

  <header>
   <h1>🩸 Blood Donation Journey</h1>
    <p>From first donation in 2001 to 2025 – a story of commitment and impact.</p>
  </header>

  <main class="timeline">
    <div class="timeline-item"><div class="year">2001</div><div class="desc"><h2>🧪 First Blood Donation</h2><p>Donated blood for the first time at a local community event.</p><p><strong>Improvement:</strong> Manual registration, basic health screening, printed certificate.</p></div></div>
    <div class="timeline-item"><div class="year">2004</div><div class="desc"><h2>🤝 Becoming a Regular Donor</h2><p>Began donating every 6 months, influencing friends to join.</p><p><strong>Improvement:</strong> College drives, permanent donor ID card introduced.</p></div></div>
    <div class="timeline-item"><div class="year">2008</div><div class="desc"><h2>📣 Community Organizer</h2><p>Helped organize donation camps with NGOs and hospitals.</p><p><strong>Improvement:</strong> Volunteer network, event planning and publicity.</p></div></div>
    <div class="timeline-item"><div class="year">2012</div><div class="desc"><h2>💉 Component Donation</h2><p>Started donating platelets and plasma in advanced hospitals.</p><p><strong>Improvement:</strong> SMS notifications, component separation awareness.</p></div></div>
    <div class="timeline-item"><div class="year">2015</div><div class="desc"><h2>🏅 Recognition & Registration</h2><p>Registered as a voluntary donor and awarded by the Red Cross.</p><p><strong>Improvement:</strong> Online donor records, tracking donations history.</p></div></div>
    <div class="timeline-item"><div class="year">2018</div><div class="desc"><h2>📱 Digital Donor</h2><p>Used mobile apps for booking, reminders and virtual camps.</p><p><strong>Improvement:</strong> GPS-enabled donation centers, e-certificates.</p></div></div>
    <div class="timeline-item"><div class="year">2020</div><div class="desc"><h2>🦠 COVID-19 Contribution</h2><p>Donated plasma for COVID-19 patients during the pandemic crisis.</p><p><strong>Improvement:</strong> Plasma testing, protective kits, COVID-safe protocols.</p></div></div>
    <div class="timeline-item"><div class="year">2023</div><div class="desc"><h2>🧭 Mentorship & Leadership</h2><p>Mentored first-time donors and trained event organizers.</p><p><strong>Improvement:</strong> Online webinars, mobile mentoring tools.</p></div></div>
    <div class="timeline-item"><div class="year">2025</div><div class="desc"><h2>🎉 Milestone Year</h2><p>Completed over 50 blood donations in 24 years of service.</p><p><strong>Improvement:</strong> Lifetime donor badge, digital recognition, health monitoring app.</p></div></div>
  </main>

  <footer>
    <p>&copy; 2025 My Blood Donation Journey | Every drop counts.</p>
  </footer>

  <button id="backToTop" title="Go to top">↑</button>
  <script>
    const btn = document.getElementById("backToTop");
    window.onscroll = function () {
      btn.style.display = window.scrollY > 200 ? "block" : "none";
    };
    btn.onclick = function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };
  </script>

</body>
</html>
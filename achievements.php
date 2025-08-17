<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Blood Donation Achievements</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    /* RESET */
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
      background: radial-gradient(circle, #ff1744 20%, transparent 70%);
      opacity: 0.05;
      transform: rotate(-45deg);
      z-index: 0;
      animation: pulseDrop 6s infinite ease-in-out;
    }

    @keyframes pulseDrop {
      0%, 100% {
        transform: rotate(-45deg) scale(1);
        opacity: 0.05;
      }
      50% {
        transform: rotate(-45deg) scale(1.2);
        opacity: 0.1;
      }
    }

    header {
      position: sticky;
      top: 0;
      z-index: 10;
      text-align: center;
      padding: 2rem 1rem;
      background: linear-gradient(to right, #9879a5, #ff1744);
      box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    }

    header h1 {
      font-size: 2.8rem;
      font-weight: 700;
      text-shadow: 0 0 8px rgba(255,23,68,0.6);
      animation: fadeIn 1s ease-out;
    }

    header h1::after {
      content: "";
      display: block;
      width: 80px;
      height: 4px;
      background: #ffebee;
      margin: 0.5rem auto 0;
      border-radius: 2px;
      animation: grow 1s ease-out forwards;
    }

    header p {
      font-size: 1.2rem;
      margin-top: 0.5rem;
      color: #ffeaea;
      animation: fadeIn 1.5s ease-out;
    }

    .timeline {
      max-width: 960px;
      margin: 2rem auto;
      padding: 1rem;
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
      border-radius: 2px;
    }

    .timeline-item {
      position: relative;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(8px);
      margin: 2rem 0;
      padding: 1.5rem 2rem;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.4s ease;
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
      width: 100px;
      height: 2px;
      background: linear-gradient(to right, #240332, transparent);
      opacity: 0.3;
    }

    .timeline-item .year {
      position: absolute;
      left: -80px;
      top: 50%;
      transform: translateY(-50%);
      background: #ff1744;
      padding: 0.5rem 1rem;
      font-weight: bold;
      border-radius: 20px;
      box-shadow: 0 0 10px rgba(255, 23, 68, 0.5);
    }

    .timeline-item h2 {
      font-size: 1.4rem;
      color: #ffeef2;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }

    .timeline-item h2 i {
      color: #ffcdd2;
    }

    .timeline-item p {
      font-size: 1rem;
      line-height: 1.6;
      color: #f1f1f1;
    }

    footer {
      text-align: center;
      padding: 1rem;
      background: rgba(0,0,0,0.3);
      color: #ccc;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    #backToTop {
      display: none;
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 44px;
      height: 44px;
      background: #240332;
      color: #fff;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      cursor: pointer;
      z-index: 1000;
      transition: background 0.3s;
    }

    #backToTop:hover {
      background: #ff5252;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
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
        left: 20px;
      }

      .timeline-item {
        margin-left: 2.5rem;
        padding: 1rem;
      }

      .timeline-item .year {
        left: -60px;
        font-size: 0.85rem;
        padding: 0.3rem 0.6rem;
      }
      .back-button {
        font-size: 0.9rem;
        padding: 0.4rem 1rem;
        top: 10px;
        left: 10px;
    }
  </style>
</head>

<body>

  <header>
     <button class="back-button" onclick="history.back()">
      <i class="fas fa-arrow-left"></i> Back
    </button>
    <h1> 🩸 Our Achievements</h1>
    <p>Blood Donation Journey (2001 - 2025)</p>
  </header>

  <section class="timeline">
    <div class="timeline-item">
      <div class="year">2001</div>
      <h2><i class="fas fa-hand-holding-heart"></i> Launched First Community-Based Blood Donation Camp</h2>
      <p>We kicked off our mission with a community‑led camp.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2005</div>
      <h2><i class="fas fa-user-friends"></i> 10,000 Donors Milestone</h2>
      <p>Reached a major milestone in donor registrations.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2010</div>
      <h2><i class="fas fa-ambulance"></i> Mobile Blood Donation Van</h2>
      <p>Introduced outreach vehicles for remote areas.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2013</div>
      <h2><i class="fas fa-award"></i> National Health Initiative Award</h2>
      <p>Recognized for exceptional public health impact.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2015</div>
      <h2><i class="fas fa-laptop-medical"></i> Digitized Donor Tracking</h2>
      <p>Launched web‑based registration and tracking platform.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2018</div>
      <h2><i class="fas fa-hospital"></i> Partnered with 100+ Hospitals</h2>
      <p>Expanded to national healthcare network coverage.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2020</div>
      <h2><i class="fas fa-globe-americas"></i> WHO Recognition During COVID‑19</h2>
      <p>Helped supply blood during pandemic emergencies.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2022</div>
      <h2><i class="fas fa-hands-helping"></i> Excellence in Humanitarian Service</h2>
      <p>Recognized globally for humanitarian outreach.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2023</div>
      <h2><i class="fas fa-robot"></i> AI‑Powered Blood Donor App Launched</h2>
      <p>Smart tech to match donors with urgent needs.</p>
    </div>

    <div class="timeline-item">
      <div class="year">2025</div>
      <h2><i class="fas fa-medal"></i> 1 Million Donations Achieved</h2>
      <p>Honored with the Lifeline Impact Award.</p>
    </div>
  </section>

  <footer>
    &copy; 2025 BloodCare Initiative. All Rights Reserved.
  </footer>

  <button id="backToTop" title="Back to top">&#8679;</button>

  <script>
    const btn = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
      btn.style.display = window.scrollY > 300 ? 'block' : 'none';
    });

    btn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    const items = document.querySelectorAll('.timeline-item');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = 1;
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.3 });

    items.forEach(item => {
      observer.observe(item);
    });
  </script>

</body>
</html>
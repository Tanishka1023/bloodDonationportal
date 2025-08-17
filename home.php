<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Blood Bank Awareness</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    * {
      box-sizing: border-box;
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('donate-blood-inscription-isolated-white-made-using-vector-red-blood-drops-heart-shape-infinity-symbol-save-life-conceptual-graphic-illustration-medical-care-symbol_570429-36115.avif') no-repeat center center fixed;
      background-size: cover;
      color: #fffcfc;
      line-height: 1.8;
      overflow-x: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background: rgba(3, 72, 72, 0.6);
      z-index: -1;
    }

    header {
      text-align: center;
      padding: 3rem 1rem;
      background: linear-gradient(to right, #4b0d06, #e74c3c);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    header h1 {
      font-size: 3.5rem;
      margin: 0;
    }

    header p {
      font-size: 1.2rem;
      margin-top: 0.5rem;
    }

    .btn {
      background: #fff;
      color: #dc4823;
      padding: 0.7rem 1.5rem;
      font-size: 1.1rem;
      border-radius: 30px;
      margin-top: 1rem;
      cursor: pointer;
      border: none;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background: #191818;
      color: #fff;
    }

    main {
      padding: 3rem 1rem;
      max-width: 1400px;
      margin: auto;
    }

    section {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      background-color: rgba(255, 255, 255, 0.08);
      border-radius: 16px;
      padding: 2.5rem;
      margin-bottom: 3rem;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
      opacity: 0;
      transform: translateY(80px);
      transition: all 1s ease;
    }

    section.active {
      opacity: 1;
      transform: translateY(0);
    }

    .text {
      flex: 1 1 55%;
      font-size: 1.3rem;
    }

    .image {
      flex: 1 1 40%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .image img {
      width: 100%;
      max-width: 520px;
      border-radius: 14px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.6);
      transition: transform 0.6s ease;
    }

    .image img:hover {
      transform: scale(1.05);
    }

    h2 {
      color: #faf7f7;
      font-size: 2.5rem;
    }

    h3 {
      color: #f1b5b5;
      margin-top: 1.2rem;
      font-size: 1.5rem;
    }

    ul, ol {
      padding-left: 1.5rem;
      font-size: 1.2rem;
    }

    li {
      margin-bottom: 0.6rem;
    }

    .icon {
      margin-right: 0.5rem;
      color: #ff4c4c;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-top: 1rem;
    }

    .card {
      background: rgba(255, 255, 255, 0.1);
      padding: 1.5rem;
      border-radius: 14px;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.2);
      color: #fff;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .video-section {
      flex-direction: column;
      text-align: center;
    }

    .video-section video {
      width: 100%;
      max-width: 900px;
      border-radius: 12px;
      margin-top: 1rem;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
    }

    .cta {
      text-align: center;
      background: rgba(214, 40, 40, 0.85);
      padding: 2rem;
      border-radius: 14px;
      flex-direction: column;
    }

    @media (max-width: 768px) {
      section {
        flex-direction: column;
        padding: 1.5rem;
      }

      header h1 {
        font-size: 2.5rem;
      }

      h2 {
        font-size: 2rem;
      }

      .text {
        font-size: 1.1rem;
      }

      .image img, .video-section video {
        max-width: 100%;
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
    <h1> 🩸 Blood Bank</h1>
    <p>Give the gift of life – Donate blood today</p>
  </header>

  <main>
    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-info-circle icon"></i>About Us</h2>
        <p>We collect, process, and distribute blood to hospitals and patients in need.</p>
      </div>
      <div class="image">
        <img src="images (5).jpeg" alt="about">
      </div>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-hospital icon"></i>What is a Blood Bank?</h2>
        <p>A blood bank stores, processes, and distributes blood to help patients during emergencies and surgeries.</p>
      </div>
      <div class="image">
        <img src="images.jpeg" alt="Blood Bank">
      </div>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-user-check icon"></i>Who Can Donate?</h2>
        <ul>
          <li><i class="fas fa-user icon"></i> Age 18–65 years</li>
          <li><i class="fas fa-weight icon"></i> Minimum weight 50kg</li>
          <li><i class="fas fa-heartbeat icon"></i> Healthy and not on certain medications</li>
          <li><i class="fas fa-clock icon"></i> At least 3 months since last donation</li>
        </ul>
      </div>
      <div class="image">
        <img src="images.png" alt="Who Can Donate">
      </div>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-heartbeat icon"></i>Why Donate?</h2>
        <div class="grid">
          <div class="card">
            <h3><i class="fas fa-life-ring icon"></i> Saves Lives</h3>
            <p>One donation can save up to three lives.</p>
          </div>
          <div class="card">
            <h3><i class="fas fa-stethoscope icon"></i> Free Health Check</h3>
            <p>Free mini health screening before donation.</p>
          </div>
          <div class="card">
            <h3><i class="fas fa-hand-holding-heart icon"></i> No Substitute</h3>
            <p>Blood can't be manufactured — only donated.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="reveal">
      <h2><i class="fas fa-star icon"></i> Benefits of Donating Blood</h2>
      <ul>
        <li><i class="fas fa-notes-medical icon"></i> Free health screening</li>
        <li><i class="fas fa-balance-scale icon"></i> Reduced iron overload</li>
        <li><i class="fas fa-heart icon"></i> Improves heart health</li>
        <li><i class="fas fa-fire icon"></i> Burns calories</li>
        <li><i class="fas fa-users icon"></i> Social satisfaction</li>
      </ul>
    </section>

    <section class="reveal">
      <h2><i class="fas fa-lightbulb icon"></i> Tips for Donors</h2>
      <ol>
        <li><i class="fas fa-utensils icon"></i> Eat iron-rich meal before donation</li>
        <li><i class="fas fa-glass-water icon"></i> Stay hydrated</li>
        <li><i class="fas fa-tshirt icon"></i> Wear short sleeves</li>
        <li><i class="fas fa-smile icon"></i> Relax during donation</li>
        <li><i class="fas fa-bed icon"></i> Rest after donation</li>
      </ol>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-syringe icon"></i>Key Functions</h2>
        <ul>
          <li><i class="fas fa-hand-holding-medical icon"></i> Blood collection</li>
          <li><i class="fas fa-vial icon"></i> Screening for diseases</li>
          <li><i class="fas fa-dna icon"></i> Typing and cross-matching</li>
          <li><i class="fas fa-tint icon"></i> Component separation</li>
          <li><i class="fas fa-temperature-low icon"></i> Cold storage</li>
          <li><i class="fas fa-ambulance icon"></i> Distribution to hospitals</li>
        </ul>
      </div>
    </section>

    <section class="reveal video-section">
      <h2><i class="fas fa-video icon"></i>Watch: See whose blood is useful to whom</h2>
      <video autoplay muted loop playsinline controls>
        <source src="WhatsApp Video 2025-07-21 at 5.56.54 PM.mp4" type="video/mp4" />
        Your browser does not support the video tag.
      </video>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-question-circle icon"></i>FAQs</h2>
        <h3><i class="fas fa-shield-virus icon"></i> Is it safe?</h3>
        <p>Yes. Only sterile, single-use equipment is used.</p>
        <h3><i class="fas fa-clock icon"></i> How often can I donate?</h3>
        <p>Every 3 months for men, every 4 months for women.</p>
        <h3><i class="fas fa-syringe icon"></i> Does it hurt?</h3>
        <p>Just a pinch, and it's over in minutes.</p>
      </div>
    </section>

    <section class="reveal">
      <div class="text">
        <h2><i class="fas fa-cogs icon"></i>How It Works</h2>
        <ol>
          <li><i class="fas fa-clipboard-user icon"></i> Register</li>
          <li><i class="fas fa-stethoscope icon"></i> Medical Checkup</li>
          <li><i class="fas fa-hand-holding-medical icon"></i> Donate Blood</li>
          <li><i class="fas fa-mug-hot icon"></i> Rest and Refreshments</li>
          <li><i class="fas fa-id-badge icon"></i> Get Donor Card</li>
        </ol>
      </div>
    </section>

    <section class="reveal cta">
      <h2><i class="fas fa-hands-helping icon"></i>Ready to Save Lives?</h2>
      <p>Join our mission. Your one donation could be someone’s only hope.</p>
      <form action="registration.php" method="get">
        <button class="btn" type="submit">Register Now</button>
      </form>
    </section>
  </main>

  <script>
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("active");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>
</body>
</html>
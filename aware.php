<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Blood Bank Awareness</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: radial-gradient(circle at top left, #fff0f0, #ffe5e5, #fff);
      color: #333;
      line-height: 1.6;
      min-height: 100vh;
    }

    /* Header */
    header {
      background: #754545;
      color: white;
      padding: 2rem 1rem;
      text-align: center;
      animation: fadeInDown 1s ease;
    }

    header h1 {
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }

    header p {
      font-size: 1.2rem;
    }

    /* Awareness Section */
    #awareness {
      background: #fdf0f0;
      padding: 2rem 1rem;
      color: #333;
      text-align: center;
    }

    #awareness .container {
      max-width: 900px;
      margin: 0 auto;
      text-align: center;
    }

    #awareness h2 {
      color: #c0392b;
      margin-bottom: 1rem;
      animation: fadeInLeft 1s ease;
    }

    /* Image row styling */
    .image-row {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin: 1rem 0;
      animation: fadeIn 1.5s ease;
    }

    .image-row img {
      width: 80px;
      height: auto;
      transition: transform 0.3s ease;
    }

    .image-row img:hover {
      transform: scale(1.1);
    }

    /* List styling */
    #awareness ul {
      list-style: none;
      padding-left: 0;
      text-align: left;
      max-width: 500px;
      margin: 0 auto;
    }

    #awareness li {
      margin: 0.5rem 0;
      padding-left: 1.5rem;
      position: relative;
    }

    #awareness li::before {
      content: "✔";
      position: absolute;
      left: 0;
    }

    /* Callout box with icon */
    .callout {
      background: #c0392b;
      color: white;
      padding: 1rem;
      margin-top: 1.5rem;
      text-align: center;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      animation: fadeInUp 1s ease;
    }

    .callout img {
      width: 40px;
      height: auto;
    }

    /* Card Sections */
    .card {
      background: white;
      margin: 1.5rem auto;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(200, 0, 0, 0.1);
      max-width: 900px;
      opacity: 0;
      animation: slideUp 1s ease forwards;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Staggered animation delays */
    .card:nth-child(1) { animation-delay: 0.2s; }
    .card:nth-child(2) { animation-delay: 0.4s; }
    .card:nth-child(3) { animation-delay: 0.6s; }
    .card:nth-child(4) { animation-delay: 0.8s; }
    .card:nth-child(5) { animation-delay: 1s; }
    .card:nth-child(6) { animation-delay: 1.2s; }
    .card:nth-child(7) { animation-delay: 1.4s; }
    .card:nth-child(8) { animation-delay: 1.6s; }
    .card:nth-child(9) { animation-delay: 1.8s; }
    .card:nth-child(10) { animation-delay: 2s; }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(200, 0, 0, 0.2);
    }

    .card h2 {
      margin-bottom: 1rem;
      color: #cc0000;
      font-size: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .card ul {
      padding-left: 1.5rem;
    }

    .card ul li {
      position: relative;
      padding-left: 1rem;
      margin-bottom: 0.7rem;
    }

    /* Animations */
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .image-row {
        flex-direction: column;
        align-items: center;
      }

      .card {
        margin: 1rem;
      }

      header h1 {
        font-size: 2rem;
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
    <h1>🩸 Blood Bank Awareness</h1>
    <p>Save lives with a click – Donate, Request, and Spread the Word.</p>
  </header>

  <section id="awareness">
    <div class="container">
      <h2>Why Donate Blood?</h2>

      <div class="image-row">
        <img src="image1.png" alt="Blood drop icon" />
        <img src="image2.png" alt="Helping hand icon" />
      </div>

      <p>
        Every two seconds, someone in the world needs blood. Just one
        donation can save up to three lives.
      </p>
      <ul>
        <li>⚕ Helps accident victims and surgery patients.</li>
        <li>Supports those with chronic illnesses or cancer.</li>
        <li>Maintains healthy blood supply in emergencies.</li>
      </ul>
      <p>
        It takes just 10 minutes, requires minimal effort, and you get a free
        health check-up!
      </p>

      <div class="callout">
        <img src="image3.png" alt="Donate life heart icon" />
        <p>You have the power to be someone's hero—donate blood today.</p>
      </div>
    </div>
  </section>

  <main>
    <section class="card"><h2>🔍 Purpose of the Website</h2>
      <ul>
        <li>Connect donors with patients.</li>
        <li>Provide real-time blood availability.</li>
        <li>Streamline donation and request process.</li>
      </ul>
    </section>

    <section class="card"><h2>❤ Importance of Blood Donation</h2>
      <ul>
        <li>Every 2 seconds, someone needs blood.</li>
        <li>One donation can save up to 3 lives.</li>
        <li>No substitute for human blood.</li>
      </ul>
    </section>

    <section class="card"><h2>🧰 Website Features</h2>
      <ul>
        <li>Donor registration/login system.</li>
        <li>Post and track blood requests.</li>
        <li>Find blood banks by location.</li>
        <li>Get notified for urgent needs.</li>
      </ul>
    </section>

    <section class="card"><h2>🎯 Target Audience</h2>
      <ul>
        <li>Voluntary donors.</li>
        <li>Hospitals & healthcare workers.</li>
        <li>Patients and families.</li>
        <li>NGOs and health campaigners.</li>
      </ul>
    </section>

    <section class="card"><h2>📢 Call to Action</h2>
      <ul>
        <li><strong>Register as a Donor</strong> – Be a hero.</li>
        <li><strong>Request Blood</strong> – Fast & easy.</li>
        <li><strong>Spread the Word</strong> – Share and save lives.</li>
      </ul>
    </section>

    <section class="card"><h2>🔒 Trust and Transparency</h2>
      <ul>
        <li>Secure and verified donor info.</li>
        <li>Privacy is protected.</li>
        <li>Backed by certified health orgs.</li>
      </ul>
    </section>

    <section class="card"><h2>💡 Benefits of the Website</h2>
      <ul>
        <li>Saves lives in emergencies.</li>
        <li>Reduces shortages.</li>
        <li>Builds donor community.</li>
      </ul>
    </section>

    <section class="card"><h2>📣 Awareness Campaign Methods</h2>
      <ul>
        <li>Social media outreach.</li>
        <li>Community programs and college drives.</li>
        <li>Flyers, QR codes, and testimonials.</li>
      </ul>
    </section>

    <section class="card"><h2>📱 Mobile Accessibility</h2>
      <ul>
        <li>Responsive mobile-friendly design.</li>
        <li>Optional app integration.</li>
      </ul>
    </section>

    <section class="card"><h2>☎ Contact & Support</h2>
      <ul>
        <li>24/7 emergency helpline.</li>
        <li>Chatbot support and FAQs.</li>
      </ul>
    </section>
  </main>

  <!-- Scroll-trigger animation -->
  <script>
    const cards = document.querySelectorAll('.card');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
        }
      });
    }, { threshold: 0.1 });

    cards.forEach(card => observer.observe(card));
  </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hemoglobin Information | Blood Bank</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* Background image and overlay */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: url('hemo.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: #333;
      line-height: 1.6;
      position: relative;
    }

    /* Overlay for readability */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.88);
      z-index: -1;
    }

    /* Header */
    header {
      background-color: #d32f2f;
      color: #fff;
      padding: 2rem;
      text-align: center;
    }

    header .subtitle {
      font-size: 1.2rem;
      margin-top: 0.5rem;
    }

    /* Main Content */
    main {
      padding: 2rem;
      max-width: 800px;
      margin: auto;
    }

    section {
      margin-bottom: 2rem;
      background-color: #fff;
      padding: 1.5rem;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    h2 {
      color: #c62828;
      margin-bottom: 0.5rem;
    }

    ul {
      list-style: disc;
      margin-left: 1.5rem;
      margin-bottom: 1rem;
    }

    .donate-button {
      display: inline-block;
      background-color: #c62828;
      color: white;
      padding: 0.8rem 1.5rem;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .donate-button:hover {
      background-color: #b71c1c;
    }

    /* Footer */
    footer {
      background-color: #eeeeee;
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      color: #777;
      margin-top: 2rem;
    }
  </style>
</head>
<body>
  <header>
    <h1>Hemoglobin Levels & Blood Donation</h1>
    <p class="subtitle">Understand your eligibility before you donate</p>
  </header>

  <main>
    <section class="info-section">
      <h2>What is Hemoglobin?</h2>
      <p>
        Hemoglobin is a protein in your red blood cells that carries oxygen throughout your body. Maintaining a healthy hemoglobin level is essential for overall health and is a key requirement for blood donation.
      </p>
    </section>

    <section class="levels-section">
      <h2>Normal Hemoglobin Levels</h2>
      <ul>
        <li><strong>Men:</strong> 13.5 to 17.5 g/dL</li>
        <li><strong>Women:</strong> 12.0 to 15.5 g/dL</li>
      </ul>
      <p>Blood donors must meet the minimum hemoglobin level to ensure both donor and recipient safety.</p>
    </section>

    <section class="importance-section">
      <h2>Why It Matters for Donation</h2>
      <p>
        Low hemoglobin may indicate anemia or other health issues. Donating with low levels can harm your health. Blood banks check hemoglobin before donation to protect you and ensure quality blood for patients.
      </p>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Blood Bank. All rights reserved.</p>
  </footer>
</body>
</html>

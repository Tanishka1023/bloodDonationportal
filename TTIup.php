<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TTI Screening | Blood Bank</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      line-height: 1.6;

      /* Background image */
      background-image: url('screening.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      position: relative;
    }

    /* White overlay for readability */
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: rgba(255, 255, 255, 0.85);
      z-index: -1;
    }

    header {
      background-color: #d32f2f;
      color: white;
      padding: 2rem;
      text-align: center;
    }

    header .subtitle {
      font-size: 1.2rem;
      margin-top: 0.5rem;
    }

    main {
      max-width: 900px;
      margin: auto;
      padding: 2rem;
    }

    section {
      margin-bottom: 2rem;
      background: #fff;
      padding: 1.5rem;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    h2 {
      color: #c62828;
      margin-bottom: 0.5rem;
    }

    ul {
      margin-left: 1.5rem;
      list-style: disc;
    }

    .btn {
      display: inline-block;
      background-color: #d32f2f;
      color: white;
      padding: 0.7rem 1.2rem;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      margin-top: 1rem;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #b71c1c;
    }

    footer {
      background-color: #eeeeee;
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      color: #666;
    }
  </style>
</head>
<body>
  <header>
    <h1>TTI Screening Module</h1>
    <p class="subtitle">Transfusion Transmitted Infections Screening | Blood Bank</p>
  </header>

  <main>
    <section>
      <h2>What is TTI Screening?</h2>
      <p>
        TTI (Transfusion Transmitted Infections) screening is the process of testing donated blood for infectious diseases that can be transmitted to recipients through transfusion. This is a critical safety measure in every blood bank.
      </p>
    </section>

    <section>
      <h2>Infections Screened</h2>
      <ul>
        <li>HIV (Human Immunodeficiency Virus)</li>
        <li>HBV (Hepatitis B Virus)</li>
        <li>HCV (Hepatitis C Virus)</li>
        <li>Syphilis</li>
        <li>Malaria (in endemic areas)</li>
      </ul>
    </section>

    <section>
      <h2>Importance of TTI Screening</h2>
      <p>
        Ensuring donated blood is free from these infections helps protect recipients from serious health risks. It also builds public trust in the blood donation process and contributes to a safer healthcare system.
      </p>
    </section>


  <footer>
    <p>&copy; 2025 Blood Bank. All rights reserved.</p>
  </footer>
</body>
</html>

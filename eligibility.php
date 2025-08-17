<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Blood Donation Eligibility</title>
  <style>
    /* Reset margin and padding */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* Background image and overlay */
    body {
      font-family: Arial, sans-serif;
      background-image: url('screening.jpg'); /* Replace with your image filename */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: #333;
      min-height: 100vh;
      position: relative;
    }

    /* Overlay for better readability */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.85);
      z-index: -1;
    }

    header {
      background-color: #c62828;
      color: white;
      padding: 20px;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .container {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      position: relative;
      z-index: 1;
    }

    h2 {
      color: #c62828;
      border-bottom: 2px solid #c62828;
      padding-bottom: 5px;
    }

    ul {
      list-style-type: disc;
      padding-left: 20px;
      margin-top: 10px;
    }

    li {
      margin-bottom: 10px;
    }

    .eligibility, .non-eligibility {
      margin-top: 20px;
    }

    @media (max-width: 600px) {
      .container {
        margin: 10px;
        padding: 15px;
      }

      header {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Blood Donation Eligibility Criteria</h1>
</header>

<div class="container">
  <div class="eligibility">
    <h2>✅ Eligible to Donate</h2>
    <ul>
      <li>Age between 18 and 65 years</li>
      <li>Weight above 50 kg</li>
      <li>Hemoglobin at least 12.5 g/dL</li>
      <li>Generally in good health</li>
      <li>Has not donated blood in the last 3 months (for men) or 4 months (for women)</li>
      <li>No major surgery in the last 6 months</li>
    </ul>
  </div>

  <div class="non-eligibility">
    <h2>❌ Not Eligible to Donate</h2>
    <ul>
      <li>Under 18 or over 65 years of age</li>
      <li>Weight below 50 kg</li>
      <li>Pregnant or breastfeeding women</li>
      <li>History of HIV, Hepatitis B or C</li>
      <li>Recent tattooing or body piercing (within 6 months)</li>
      <li>Under medication for major illness</li>
    </ul>
  </div>
</div>

</body>
</html>

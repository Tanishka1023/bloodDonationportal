<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blood Donation Certificate</title>
  <style>
    body {
      font-family: 'Georgia', serif;
      text-align: center;
      padding: 20px;
      background: #f0f0f0;
    }

    h1 {
      color: #c0392b;
      margin-bottom: 20px;
    }

    /* Form Container */
    .form-container {
      background: white;
      padding: 20px;
      margin: 20px auto;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      display: inline-block;
    }

    input {
      margin: 10px;
      padding: 8px;
      width: 80%;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background: #c0392b;
      color: white;
      border: none;
      padding: 10px 20px;
      margin-top: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    button:hover {
      background: #a93226;
    }

    /* Certificate Styles */
    .certificate {
      display: none;
      width: 85%;
      margin: auto;
      padding: 50px;
      border: 12px double #c0392b;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      position: relative;
      background: linear-gradient(to bottom, #fffaf5, #ffeaea);
    }

    .certificate h2 {
      color: #c0392b;
      font-size: 32px;
      margin-bottom: 10px;
    }

    .certificate p {
      font-size: 18px;
      margin: 15px 0;
    }

    #certName {
      font-size: 30px;
      font-weight: bold;
      color: #2c3e50;
    }

    .certificate-number {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 14px;
      font-style: italic;
      color: #7f8c8d;
    }

    .signature {
      margin-top: 60px;
      display: flex;
      justify-content: space-between;
      padding: 0 60px;
    }

    .signature div {
      text-align: center;
    }

    /* Make black signatures look like blue ink */
    .signature img {
      width: 150px;
      height: auto;
      filter: invert(17%) sepia(98%) saturate(6000%) hue-rotate(190deg) brightness(95%) contrast(105%);
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    /* fallback text style if no signature image */
    .signature .text-sign {
      font-family: 'Brush Script MT', cursive;
      font-size: 24px;
      color: #2c3e50;
    }

    .logo-left {
      position: absolute;
      top: 20px;
      left: 20px;
      width: 80px;
      height: auto;
    }

    .download-btn {
      margin-top: 30px;
      background: #27ae60;
      font-size: 18px;
      padding: 12px 24px;
    }

    .download-btn:hover {
      background: #1e8449;
    }

    .thanks {
      margin-top: 30px;
      font-size: 20px;
      font-style: italic;
      color: #c0392b;
    }
  </style>
</head>
<body>
  <h1>Blood Donation Certificate</h1>

  <!-- Form -->
  <div class="form-container" id="formContainer">
    <input type="text" id="name" placeholder="Enter donor's name" required><br>
    <button onclick="generateCertificate()">🩸 Generate Certificate</button>
  </div>

  <!-- Certificate -->
  <div class="certificate" id="certificate">
    <span class="certificate-number" id="certNumber"></span>
    <!-- Uploaded image on top-left -->
    <img src="cerlogo.jpg" class="logo-left" alt="Certificate Logo">

    <h2>Certificate of Appreciation</h2>
    <p>This certificate is proudly presented to</p>
    <h1 id="certName"></h1>
    <p>for their noble contribution in donating blood.</p>
    <p>Issued by <b>Tara Hospital</b></p>

    <div class="thanks">❤ Thank you for saving lives through your generosity! ❤</div>

    <div class="signature">
      <div>
        <!-- Replace 'sign_john.png' with real scanned signature -->
        <img src="sign_john.png" alt="Authorized Signatory Signature" 
             onerror="this.style.display='none';this.insertAdjacentHTML('afterend','<div class=text-sign>Dr. John Smith</div>');">
        <p><b>Dr. John Smith</b><br>Authorized Signatory</p>
      </div>
      <div>
        <!-- Replace 'sign_emily.png' with real scanned signature -->
        <img src="sign_emily.png" alt="Head of Organization Signature" 
             onerror="this.style.display='none';this.insertAdjacentHTML('afterend','<div class=text-sign>Dr. Emily Johnson</div>');">
        <p><b>Dr. Emily Johnson</b><br>Head of Tara Hospital</p>
      </div>
    </div>

    <button class="download-btn" onclick="downloadCertificate()">⬇ Download Certificate</button>
  </div>

  <script>
    function generateCertificate() {
      const name = document.getElementById("name").value;

      if(name){
        document.getElementById("certName").innerText = name;

        // Generate unique certificate number
        const certNum = "BD-" + Math.floor(Math.random() * 90000 + 10000);
        document.getElementById("certNumber").innerText = "Certificate No: " + certNum;

        // Hide form and show certificate
        document.getElementById("formContainer").style.display = "none";
        document.getElementById("certificate").style.display = "block";
      } else {
        alert("Please enter donor's name!");
      }
    }

    function downloadCertificate() {
      window.print();
    }
  </script>
</body>
</html>
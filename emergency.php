<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Emergency Helpline - Blood Donation</title>

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #fff5f5;
      color: #333;
    }

    header {
      background: #c1121f;
      color: white;
      text-align: center;
      padding: 20px;
    }

    header h1 { margin: 0; font-size: 26px; }

    .container {
      max-width: 900px;
      margin: 20px auto;
      padding: 15px;
    }

    .helpline-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .helpline-card h2 {
      margin-top: 0;
      color: #c1121f;
    }

    .helpline-card p {
      font-size: 16px;
      margin: 8px 0;
    }

    #map {
      height: 450px;
      border: 2px solid #c1121f;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(198, 40, 40, 0.6);
      margin-top: 15px;
    }

    .mic-btn {
      position: fixed;
      bottom: 20px;
      right: 100px;
      background: #0077cc;
      color: white;
      padding: 12px 18px;
      border-radius: 50px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      font-weight: bold;
      transition: 0.3s;
      z-index: 1000;
    }

    .mic-btn.listening {
      background-color: #005bb5;
      box-shadow: 0 0 12px blue;
    }

    /* Live Chat Button */
    .menu {
      list-style: none;
      margin: 15px 0 0 0;
      padding: 0;
      text-align: left;  /* align left under map */
    }

    .menu li {
      display: inline-block;
    }

    .menu li a {
      text-decoration: none;
      color: white;
      background: #c1121f;
      padding: 10px 18px;
      border-radius: 6px;
      font-weight: bold;
      transition: 0.3s;
      font-family: Arial, sans-serif;
    }

    .menu li a:hover {
      background: #a50f19;
      color: #fff200;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    footer {
      text-align: center;
      padding: 15px;
      background: #f1f1f1;
      margin-top: 30px;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <header>
    <h1>🚨 Emergency Helpline</h1>
    <p>Blood Donation Support 24/7</p>
  </header>

  <div class="container">
    <div class="helpline-card">
      <h2>📞 Emergency Contact Numbers</h2>
      <p>Blood Bank Helpline: <a href="tel:+919876543210">+91 98765 43210</a></p>
      <p>Ambulance: <a href="tel:108">108</a></p>
      <p>Emergency Support: <a href="tel:+911122233344">+91 1122 233344</a></p>
    </div>

    <div class="helpline-card">
      <h2>✉ Email Support</h2>
      <p>For urgent queries: <a href="mailto:emergency@bloodbank.org">emergency@bloodbank.org</a></p>
      <p>General Support: <a href="mailto:help@bloodbank.org">help@bloodbank.org</a></p>
    </div>

    <div class="helpline-card">
      <h2>🏥 Nearest Blood Bank & Hospital</h2>
      <p><b>Tara Hospital:</b> Uran Islampur</p>
      <div id="map"></div>

      <!-- Live Chat Button directly under map -->
      <ul class="menu">
        <li><a href="faq.php">💬 Live Chat</a></li>
      </ul>
    </div>
  </div>

  <div class="mic-btn" id="micBtn">🎤 Voice Commands</div>

  <footer>
    &copy; 2025 Blood Donation Awareness | Emergency Helpline
  </footer>

  <!-- Leaflet & Routing Scripts -->
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

  <script>
    function openChat() {
      alert("Connecting you to our emergency chat support...");
    }

    const hospitalLat = 17.051073;
    const hospitalLng = 74.261742;
    const map = L.map('map').setView([hospitalLat, hospitalLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const hospitalMarker = L.marker([hospitalLat, hospitalLng]).addTo(map);
    hospitalMarker.bindPopup("<b>Tara Hospital</b><br><a href='http://localhost/tara/' target='_blank'>Visit Website</a>");

    function speak(text) {
      if ('speechSynthesis' in window) {
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'en-US';
        speechSynthesis.speak(utterance);
      }
    }

    map.locate({setView: true, maxZoom: 16});
    map.on("locationfound", function(e) {
      const userLatLng = e.latlng;
      L.marker(userLatLng).addTo(map).bindPopup("📍 You are here").openPopup();

      const routingControl = L.Routing.control({
        waypoints: [
          L.latLng(userLatLng.lat, userLatLng.lng),
          L.latLng(hospitalLat, hospitalLng)
        ],
        routeWhileDragging: false,
        show: false,
        createMarker: () => null
      }).addTo(map);

      routingControl.on('routesfound', function(event) {
        const route = event.routes[0];
        const steps = route.instructions || route.segments?.[0]?.steps || [];

        speak("Starting directions to Tara Hospital.");

        for (let i = 0; i < steps.length; i++) {
          const step = steps[i];
          const dist = step.distance ? Math.round(step.distance) : null;
          const msg = dist ? `${step.instruction}. In ${dist} meters.` : step.instruction;

          setTimeout(() => {
            speak(msg);
          }, i * 4000);
        }
      });
    });

    map.on("locationerror", function() {
      alert("Could not access your location. Please enable GPS.");
    });

    const micBtn = document.getElementById("micBtn");
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition) {
      const recognition = new SpeechRecognition();
      recognition.continuous = true;
      recognition.lang = "en-US";

      recognition.onresult = function(event) {
        const transcript = event.results[event.results.length - 1][0].transcript.trim().toLowerCase();
        console.log("Voice command:", transcript);

        if (transcript.includes("call ambulance")) {
          window.location.href = "tel:108";
        } else if (transcript.includes("call blood bank")) {
          window.location.href = "tel:+919876543210";
        } else if (transcript.includes("email emergency")) {
          window.location.href = "mailto:emergency@bloodbank.org";
        } else if (transcript.includes("live chat")) {
          openChat();
        } else if (transcript.includes("give directions")) {
          speak("Starting directions to Tara Hospital.");
        } else if (transcript.includes("stop")) {
          recognition.stop();
          micBtn.classList.remove("listening");
          micBtn.innerText = "🎤 Voice Commands";
          speak("Voice commands stopped.");
        } else {
          speak("Sorry, I didn't understand the command.");
        }
      };

      micBtn.addEventListener("click", () => {
        if (micBtn.classList.contains("listening")) {
          recognition.stop();
          micBtn.classList.remove("listening");
          micBtn.innerText = "🎤 Voice Commands";
        } else {
          recognition.start();
          micBtn.classList.add("listening");
          micBtn.innerText = "🎤 Listening...";
        }
      });
    } else {
      micBtn.disabled = true;
      micBtn.innerText = "🎤 Voice Not Supported";
    }
  </script>
</body>
</html>

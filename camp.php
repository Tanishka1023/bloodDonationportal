<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Camp Management Portal</title>
  <style>
    :root{
      --primary:#e63946;
      --primary-dark:#b91d2c;
      --bg:#f9fafb;
      --text:#1a1a1a;
      --muted:#6b7280;
      --ring:rgba(230,57,70,.25);
      --border:#e5e7eb;
      --card-bg:#fff;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.5;
      padding:20px;
    }
    h1,h2{font-weight:800;margin-bottom:10px}
    h1{font-size:clamp(24px,4vw,32px)}
    h2{font-size:clamp(18px,3vw,22px);margin-top:20px}

    /* === Card === */
    .card{
      background:var(--card-bg);
      border:1px solid var(--border);
      border-radius:12px;
      padding:16px;
      box-shadow:0 4px 16px rgba(0,0,0,.05);
      margin-bottom:20px;
      animation:fade-up .5s ease both;
    }
    @keyframes fade-up{
      from{opacity:0;transform:translateY(8px)}
      to{opacity:1;transform:translateY(0)}
    }

    /* === Form Fields === */
    label{ font-size:14px; font-weight:600; display:block; margin-bottom:6px; }
    input,textarea,button{
      width:100%; padding:10px 12px;
      border-radius:8px; border:1px solid var(--border);
      font:inherit; transition:border-color .15s ease, box-shadow .15s ease;
    }
    input:focus,textarea:focus{
      outline:3px solid var(--ring);
      border-color:var(--primary);
    }
    textarea{resize:vertical;min-height:60px}

    /* === Button === */
    button{
      background:var(--primary); color:#fff;
      font-weight:700; cursor:pointer;
      border:none; transition:background .15s ease, transform .15s ease;
    }
    button:hover{background:var(--primary-dark);transform:translateY(-1px)}
    button:active{transform:translateY(0)}

    /* === Camp List Styling === */
    .camp-section {
      background: linear-gradient(135deg, #ffe6e6, #fff5f5);
      border-radius: 12px; padding: 16px;
    }
    .camp-grid{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
      gap:16px;
    }
    .camp-card{
      background:#fff;
      border:1px solid var(--border);
      border-radius:12px;
      padding:14px;
      box-shadow:0 2px 10px rgba(0,0,0,.05);
      transition:transform .2s ease, box-shadow .2s ease;
    }
    .camp-card:hover{
      transform:translateY(-2px);
      box-shadow:0 4px 16px rgba(0,0,0,.08);
    }
    .camp-card h3{ margin:0 0 6px; font-size:18px; font-weight:700; }
    .camp-card p{ margin:4px 0; font-size:14px; color:var(--muted); }
    .camp-card .register-btn{
      display:inline-block;
      margin-top:10px;
      background:var(--primary);
      padding:8px 12px;
      font-size:14px;
      font-weight:600;
      color:#fff;
      border:none;
      border-radius:8px;
      cursor:pointer;
    }
    .camp-card .register-btn:hover{ background:var(--primary-dark); }
    .expired{ background:#ffe6e6; border-color:#f5b5b5; }
    .expired h3{ color:#b91d2c; }
    .participant-list{ margin-top:8px; padding-left:16px; }
    .participant-list li{ font-size:14px; color:var(--text); }

    /* === Admin Icon === */
    .admin-icon{
      position:fixed; bottom:20px; right:20px;
      width:60px; height:60px;
      background:var(--primary); border-radius:50%;
      display:flex; justify-content:center; align-items:center;
      cursor:pointer;
      box-shadow:0 4px 10px rgba(0,0,0,.15);
      animation:pulse 2s infinite;
      z-index:1000;
    }
    .admin-icon svg{ width:30px; height:30px; fill:#fff; }
    @keyframes pulse{
      0%{transform:scale(1)}
      50%{transform:scale(1.1)}
      100%{transform:scale(1)}
    }

    /* Hidden admin form */
    #adminFormContainer{ display:none; }
  </style>
</head>
<body>
  <h1>Camp Management Portal</h1>

  <!-- Hidden Admin Form -->
  <div class="card" id="adminFormContainer">
    <h2>Create a New Camp</h2>
    <form id="campForm">
      <label for="campName">Camp Name</label>
      <input type="text" id="campName" required placeholder="e.g., Blood Donation Camp" />
      
      <label for="campDate">Date</label>
      <input type="date" id="campDate" required />
      
      <label for="campLocation">Location</label>
      <input type="text" id="campLocation" required placeholder="e.g., City Hall, Pune" />
      
      <label for="campDesc">Description</label>
      <textarea id="campDesc" placeholder="Brief details about the camp"></textarea>
      
      <button type="submit" style="margin-top:10px">Add Camp</button>
    </form>
  </div>

  <!-- Camp Listings -->
  <div class="card camp-section">
    <h2>Upcoming Camps</h2>
    <div class="camp-grid" id="campList"></div>
  </div>

  <!-- Floating Blood Icon -->
  <div class="admin-icon" id="adminIcon" title="Admin Login">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
      <path d="M12 2C12 2 5 9.5 5 15a7 7 0 0014 0c0-5.5-7-13-7-13z"/>
    </svg>
  </div>

  <script>
    const campForm = document.getElementById('campForm');
    const campList = document.getElementById('campList');
    const adminIcon = document.getElementById('adminIcon');
    const adminFormContainer = document.getElementById('adminFormContainer');

    let camps = [];
    const adminPassword = "bloodadmin123";

    // Admin login
    adminIcon.addEventListener('click', () => {
      const entered = prompt("Enter Admin Password:");
      if(entered === adminPassword){
        adminFormContainer.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        alert("Incorrect password! Access denied.");
      }
    });

    // Add camp form submit
    campForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const campName = document.getElementById('campName').value.trim();
      const campDate = document.getElementById('campDate').value;
      const campLocation = document.getElementById('campLocation').value.trim();
      const campDesc = document.getElementById('campDesc').value.trim();

      const exists = camps.some(c => c.name.toLowerCase() === campName.toLowerCase() && c.date === campDate);
      if (exists) {
        alert("This camp is already listed.");
        return;
      }

      const minAllowedDate = new Date('2025-06-01');
      const selectedDate = new Date(campDate);
      if (selectedDate < minAllowedDate) {
        alert("Camp date must be from June 2025 onwards.");
        return;
      }

      const camp = {
        name: campName,
        date: campDate,
        location: campLocation,
        desc: campDesc,
        participants: [],
        expired: false
      };

      camps.push(camp);
      campForm.reset();
      adminFormContainer.style.display = 'none';
      updateExpiredCamps();
      renderCamps();
    });

    // Auto-mark expired camps
    function updateExpiredCamps() {
      const today = new Date();
      camps.forEach(camp => {
        const campDateObj = new Date(camp.date);
        if (campDateObj < today) {
          camp.expired = true;
        }
      });
    }

    // Render camps list dynamically
    function renderCamps(){
      campList.innerHTML = '';
      camps.forEach((camp, index) => {
        const campEl = document.createElement('div');
        campEl.className = 'camp-card' + (camp.expired ? ' expired' : '');
        campEl.innerHTML = `
          <h3>${camp.name} ${camp.expired ? '(Expired)' : ''}</h3>
          <p><strong>Date:</strong> ${camp.date}</p>
          <p><strong>Location:</strong> ${camp.location}</p>
          <p>${camp.desc || ''}</p>
          ${!camp.expired ? `<button class="register-btn" data-index="${index}">REGISTER NOW</button>` : ''}
          ${camp.participants.length ? `<ul class="participant-list">${camp.participants.map(p=>`<li>${p}</li>`).join('')}</ul>` : ''}
        `;
        campList.appendChild(campEl);
      });
    }

    // Register participants
    campList.addEventListener('click', (e) => {
      if(e.target.classList.contains('register-btn')){
        const idx = e.target.dataset.index;
        const name = prompt('Enter participant name:');
        if(name){
          camps[idx].participants.push(name.trim());
          renderCamps();
        }
      }
    });

    setInterval(() => {
      updateExpiredCamps();
      renderCamps();
    }, 60000);

    updateExpiredCamps();
    renderCamps();
  </script>
</body>
</html>

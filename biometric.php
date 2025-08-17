<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Blood Bank Portal – Biometric & RFID Demo</title>
  <meta name="description" content="Demo portal showing how biometric auth and RFID tracking integrate in a blood bank system. Single-file HTML+CSS+JS.">
  <style>
    :root {
      --bg: #0b1220;
      --panel: #111a2b;
      --muted: #7082a6;
      --text: #e8eefc;
      --accent: #7c3aed;
      --accent-2: #22c55e;
      --danger: #ef4444;
      --warn: #f59e0b;
      --ok: #10b981;
      --ring: rgba(124, 58, 237, .35);
      --chip: #17233a;
      --chip-border: #223359;
      --shadow: 0 10px 25px rgba(0,0,0,.35);
      --radius: 18px;
      --radius-sm: 12px;
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body {
      margin: 0;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Apple Color Emoji", "Segoe UI Emoji";
      background: radial-gradient(1200px 600px at 10% -10%, #18243a 0%, var(--bg) 50%),
                  radial-gradient(1200px 600px at 110% 10%, #1a1f35 0%, var(--bg) 40%);
      color: var(--text);
      letter-spacing: .2px;
    }

    /* Utility */
    .container { max-width: 1200px; margin: 0 auto; padding: 24px; }
    .grid { display: grid; gap: 20px; }
    .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .row { display:flex; gap: 12px; align-items:center; flex-wrap: wrap; }
    .hidden { display: none !important; }
    .card {
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.0)) , var(--panel);
      border: 1px solid rgba(255,255,255,.06);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 18px 18px 16px;
    }
    .card h3 { margin: 0 0 12px; font-size: 18px; letter-spacing:.3px; }

    /* Topbar */
    .topbar {
      position: sticky; top: 0; z-index: 50;
      backdrop-filter: blur(8px);
      background: linear-gradient(180deg, rgba(11,18,32,.85), rgba(11,18,32,.55));
      border-bottom: 1px solid rgba(255,255,255,.06);
    }
    .brand { font-weight: 800; letter-spacing:.5px; }
    .brand .dot { color: var(--accent); }

    /* Buttons */
    button, .btn {
      appearance: none; border: 0; cursor: pointer; color: var(--text);
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.05));
      padding: 10px 14px; border-radius: 12px; transition: .2s ease; font-weight: 600;
      border: 1px solid rgba(255,255,255,.08);
    }
    button:hover, .btn:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(0,0,0,.35); }
    .btn-primary { background: linear-gradient(180deg, #7c3aed, #6d28d9); border-color: rgba(124,58,237,.6); }
    .btn-success { background: linear-gradient(180deg, #10b981, #059669); border-color: rgba(16,185,129,.6); }
    .btn-danger { background: linear-gradient(180deg, #ef4444, #dc2626); border-color: rgba(239,68,68,.6); }
    .btn-ghost { background: transparent; border-color: rgba(255,255,255,.1); }

    /* Inputs */
    label { font-size: 12px; color: var(--muted); display:block; margin-bottom: 6px; }
    input, select, textarea {
      width: 100%; padding: 10px 12px; border-radius: 12px; background: #0e1727; color: var(--text);
      border: 1px solid rgba(255,255,255,.08);
      outline: none; transition: border .2s, box-shadow .2s;
    }
    input:focus, select:focus, textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px var(--ring);
    }
    .kbd { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 12px; padding: 2px 6px; border-radius: 8px; background: var(--chip); border: 1px solid var(--chip-border); }

    /* Pills & badges */
    .pill { display:inline-flex; gap: 8px; align-items:center; padding: 6px 10px; border-radius: 999px; background: var(--chip); border: 1px solid var(--chip-border); font-size: 12px; color: var(--muted); }
    .pill .dot { width:8px; height:8px; border-radius: 999px; background: var(--muted); }
    .pill.good .dot{ background: var(--ok); }
    .pill.warn .dot{ background: var(--warn); }
    .pill.bad .dot{ background: var(--danger); }

    /* Tables */
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 10px 12px; border-bottom: 1px dashed rgba(255,255,255,.06); font-size: 14px; }
    thead th { color: var(--muted); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: .7px; }
    tbody tr:hover { background: rgba(255,255,255,.03); }

    /* Layout */
    .layout { display:grid; grid-template-columns: 260px 1fr; gap: 20px; }
    .sidebar { position: sticky; top: 64px; height: calc(100vh - 84px); overflow:auto; padding-right: 6px; }
    .nav a { display:flex; align-items:center; gap: 10px; padding: 10px 12px; border-radius: 12px; color: var(--text); text-decoration:none; border: 1px solid transparent; }
    .nav a:hover, .nav a.active { background: rgba(124,58,237,.1); border-color: rgba(124,58,237,.35); }

    /* Toast */
    .toast {
      position: fixed; right: 20px; bottom: 20px; background: #0e1727; border:1px solid rgba(255,255,255,.1); padding: 12px 14px; border-radius: 12px; box-shadow: var(--shadow);
      max-width: 360px; display:none;
    }

    /* Modal */
    .modal-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,.5); display: none; align-items: center; justify-content: center; }
    .modal { background: var(--panel); border: 1px solid rgba(255,255,255,.08); border-radius: var(--radius); padding: 20px; width: 420px; max-width: calc(100vw - 32px); box-shadow: var(--shadow); }

    /* Login */
    .login-wrap { display:grid; place-items:center; min-height: 100vh; padding: 24px; }
    .login-card { max-width: 460px; width: 100%; }

    /* Responsive */
    @media (max-width: 980px) {
      .layout { grid-template-columns: 1fr; }
      .sidebar { position: relative; height: auto; }
      .grid-3 { grid-template-columns: 1fr; }
      .grid-2 { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <!-- Topbar -->
  <header class="topbar">
    <div class="container row" role="navigation" aria-label="Top bar">
      <div class="row" style="gap:8px">
        <div class="brand" aria-label="Blood Bank brand">BloodBank<span class="dot">●</span>Portal</div>
        <span class="pill"><span class="dot"></span><span id="envLabel">DEMO — Local Only</span></span>
      </div>
      <div class="row" style="margin-left:auto">
        <span class="pill good" title="Cold chain status ok"><span class="dot"></span>Cold chain stable</span>
        <span class="pill" id="clockPill"><span class="dot"></span><span id="clock">--:--</span></span>
        <button class="btn btn-ghost" id="logoutBtn" aria-label="Logout" title="Logout" disabled>Logout</button>
      </div>
    </div>
  </header>

  <!-- Login -->
  <main id="loginScreen" class="login-wrap" aria-labelledby="loginHeader">
    <section class="card login-card" role="dialog" aria-modal="true" aria-labelledby="loginHeader">
      <h1 id="loginHeader" style="margin-top:0">Secure Sign‑In</h1>
      <p style="color:var(--muted); margin-top:6px">This demo simulates biometric authentication. In a real deployment, integrate with OS / device biometric SDKs (WebAuthn / FIDO2) or vendor readers.</p>
      <div class="grid grid-2" style="margin-top:14px">
        <div>
          <label for="staffId">Staff ID</label>
          <input id="staffId" placeholder="e.g., BB-1029" autocomplete="username" />
        </div>
        <div>
          <label for="role">Role</label>
          <select id="role" aria-label="Select role">
            <option>Technician</option>
            <option>Pathologist</option>
            <option>Nurse</option>
            <option>Administrator</option>
          </select>
        </div>
      </div>
      <div class="row" style="margin-top:14px">
        <button id="biometricBtn" class="btn btn-primary" aria-label="Scan fingerprint">🔒 Scan Fingerprint</button>
        <button id="fallbackBtn" class="btn" aria-label="Use passcode">Use Passcode</button>
      </div>
      <p style="color:var(--muted); margin:14px 0 0">Tip: Press <span class="kbd">B</span> to simulate biometric success, <span class="kbd">F</span> for fail.</p>
    </section>
  </main>

  <!-- App -->
  <div id="app" class="container hidden" aria-live="polite">
    <div class="layout" role="region" aria-label="Application layout">
      <aside class="sidebar card" aria-label="Sidebar navigation">
        <nav class="nav" id="sideNav">
          <a href="#dashboard" data-screen="dashboard" class="active">🏠 Dashboard</a>
          <a href="#rfid" data-screen="rfid">📶 RFID Scan</a>
          <a href="#inventory" data-screen="inventory">🧪 Inventory</a>
          <a href="#issue" data-screen="issue">🩸 Issue Unit</a>
          <a href="#audits" data-screen="audits">🧾 Audit Log</a>
          <a href="#settings" data-screen="settings">⚙ Settings</a>
        </nav>
        <hr style="border-color: rgba(255,255,255,.06)">
        <div>
          <h3 style="margin-top:0">Cold Chain</h3>
          <div class="row" style="justify-content:space-between">
            <span class="pill good"><span class="dot"></span>2–6°C</span>
            <span class="pill"><span class="dot"></span>Warehouse A</span>
          </div>
          <p style="color:var(--muted); font-size:12px; margin-top:10px">Alerts trigger if any unit goes above 6°C for >30 minutes.</p>
        </div>
      </aside>

      <section class="grid" id="screenContainer">
        <!-- Dashboard Screen -->
        <div id="screen-dashboard" class="card">
          <div class="row" style="justify-content:space-between; align-items:baseline">
            <h2 style="margin:4px 0 12px">Overview</h2>
            <span class="pill"><span class="dot"></span>Signed in as <strong id="whoami">—</strong></span>
          </div>
          <div class="grid grid-3">
            <div class="card">
              <h3>Stock Summary</h3>
              <div class="row">
                <div class="pill"><span class="dot"></span>O+ <strong id="oPosCount">0</strong></div>
                <div class="pill"><span class="dot"></span>A+ <strong id="aPosCount">0</strong></div>
                <div class="pill"><span class="dot"></span>B+ <strong id="bPosCount">0</strong></div>
                <div class="pill warn"><span class="dot"></span>Expiring <strong id="expiringCount">0</strong></div>
              </div>
            </div>
            <div class="card">
              <h3>Quick Actions</h3>
              <div class="row">
                <button class="btn" data-screen-jump="rfid">Scan RFID</button>
                <button class="btn" data-screen-jump="issue">Issue Unit</button>
                <button class="btn" data-screen-jump="inventory">Review Inventory</button>
              </div>
            </div>
            <div class="card">
              <h3>Compliance</h3>
              <ul style="margin:0; padding-left:18px; color:var(--muted)">
                <li>Two-factor: <strong>Biometric + Role</strong></li>
                <li>Traceability: <strong>RFID per unit</strong></li>
                <li>Audit: <strong>Immutable trail</strong></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- RFID Screen -->
        <div id="screen-rfid" class="card hidden">
          <h2 style="margin:4px 0 12px">RFID Scan</h2>
          <div class="grid grid-2">
            <div class="card">
              <h3>Reader</h3>
              <label for="rfidInput">Simulate RFID Tag ID</label>
              <input id="rfidInput" placeholder="e.g., RFID-000112" aria-describedby="rfidHelp" />
              <p id="rfidHelp" style="color:var(--muted); font-size:12px; margin-top:8px">In production, listen to a serial/USB/BLE reader. Here we emulate a scan.</p>
              <div class="row" style="margin-top:10px">
                <button id="btnScan" class="btn btn-primary">Scan</button>
                <button id="btnGenerate" class="btn">Generate New Unit</button>
              </div>
            </div>
            <div class="card">
              <h3>Unit Details</h3>
              <table>
                <tbody id="rfidDetails">
                  <tr><td colspan="2" style="color:var(--muted)">No scan yet.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Inventory Screen -->
        <div id="screen-inventory" class="card hidden">
          <h2 style="margin:4px 0 12px">Inventory</h2>
          <div class="row" style="justify-content:space-between">
            <div class="row">
              <label for="filterGroup" style="margin:0 8px 0 0">Filter Group</label>
              <select id="filterGroup">
                <option value="all">All</option>
              </select>
              <label for="filterStatus" style="margin-left:10px; margin-bottom:0">Status</label>
              <select id="filterStatus">
                <option value="all">All</option>
                <option value="ok">OK</option>
                <option value="expiring">Expiring</option>
                <option value="expired">Expired</option>
              </select>
            </div>
            <div class="row">
              <input id="searchInv" placeholder="Search by Unit ID / Donor ID" style="min-width:260px" />
            </div>
          </div>
          <div class="card" style="margin-top:12px; overflow:auto">
            <table aria-label="Inventory table">
              <thead>
                <tr>
                  <th>Unit ID</th><th>RFID</th><th>Group</th><th>Donor</th><th>Collected</th><th>Expiry</th><th>Status</th><th>Actions</th>
                </tr>
              </thead>
              <tbody id="invBody"></tbody>
            </table>
          </div>
        </div>

        <!-- Issue Screen -->
        <div id="screen-issue" class="card hidden">
          <h2 style="margin:4px 0 12px">Issue Blood Unit</h2>
          <div class="grid grid-2">
            <div class="card">
              <h3>Patient Details</h3>
              <div class="grid grid-2">
                <div><label for="patientId">Patient ID</label><input id="patientId" placeholder="e.g., PT-9021" /></div>
                <div><label for="patientGroup">Required Group</label>
                  <select id="patientGroup"></select>
                </div>
              </div>
              <div style="margin-top:10px">
                <label for="crossmatch">Crossmatch Result</label>
                <select id="crossmatch">
                  <option value="compatible">Compatible</option>
                  <option value="incompatible">Incompatible</option>
                </select>
              </div>
              <div class="row" style="margin-top:12px">
                <button id="findMatch" class="btn">Find Compatible Unit</button>
              </div>
            </div>
            <div class="card">
              <h3>Selected Unit</h3>
              <div id="selectedUnit" style="color:var(--muted)">No unit selected</div>
              <div class="row" style="margin-top:12px">
                <button id="confirmIssue" class="btn btn-success" disabled>Confirm Issue</button>
                <button id="cancelIssue" class="btn btn-ghost" disabled>Cancel</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Audits Screen -->
        <div id="screen-audits" class="card hidden">
          <h2 style="margin:4px 0 12px">Audit Log</h2>
          <div class="card" style="overflow:auto">
            <table aria-label="Audit table">
              <thead>
                <tr>
                  <th>Time</th><th>Actor</th><th>Action</th><th>Details</th>
                </tr>
              </thead>
              <tbody id="auditBody"></tbody>
            </table>
          </div>
        </div>

        <!-- Settings Screen -->
        <div id="screen-settings" class="card hidden">
          <h2 style="margin:4px 0 12px">Settings</h2>
          <div class="grid grid-2">
            <div class="card">
              <h3>Biometric</h3>
              <p style="color:var(--muted)">Toggle biometric enforcement. In production, integrate with WebAuthn/FIDO2 or device SDKs; map templates to staff.</p>
              <div class="row">
                <label><input type="checkbox" id="enforceBiometric" checked> Enforce biometric on login</label>
              </div>
            </div>
            <div class="card">
              <h3>RFID Reader</h3>
              <label for="readerMode">Reader Mode</label>
              <select id="readerMode">
                <option value="emulate">Emulate (Demo)</option>
                <option value="serial" disabled>Serial COM (Prod)</option>
                <option value="ble" disabled>Bluetooth LE (Prod)</option>
              </select>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!-- Modal: Passcode Fallback -->
  <div id="modalBack" class="modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal" role="document">
      <h3 style="margin-top:0">Enter Passcode</h3>
      <label for="passcode">Temporary passcode (demo: <span class="kbd">123456</span>)</label>
      <input id="passcode" placeholder="" inputmode="numeric" />
      <div class="row" style="margin-top:12px; justify-content:flex-end">
        <button class="btn btn-ghost" id="cancelPass">Cancel</button>
        <button class="btn btn-primary" id="confirmPass">Verify</button>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script>
    // ====== Demo Data & Helpers ======
    const $ = (sel, root=document) => root.querySelector(sel);
    const $$ = (sel, root=document) => [...root.querySelectorAll(sel)];
    const fmtDate = d => new Date(d).toLocaleString();
    const fmtYMD = d => new Date(d).toISOString().slice(0,10);
    const addDays = (d, n) => { const nd = new Date(d); nd.setDate(nd.getDate()+n); return nd; };
    const uid = (p="U-") => p + Math.random().toString(36).slice(2,8).toUpperCase();
    const now = () => new Date();

    const BLOOD_GROUPS = ["O+","O-","A+","A-","B+","B-","AB+","AB-"];
    const COMPATIBILITY = {
      "O-": ["O-"],
      "O+": ["O+","O-"],
      "A-": ["A-","O-"],
      "A+": ["A+","A-","O+","O-"],
      "B-": ["B-","O-"],
      "B+": ["B+","B-","O+","O-"],
      "AB-": ["AB-","A-","B-","O-"],
      "AB+": ["AB+","AB-","A+","A-","B+","B-","O+","O-"]
    };

    let state = {
      signedIn: false,
      actor: null,
      inventory: [],
      audits: []
    };

    function seedInventory() {
      const today = now();
      const sample = [
        { group: "O+", donor: "DN-1201", days: 35 },
        { group: "A+", donor: "DN-1183", days: 20 },
        { group: "B+", donor: "DN-1177", days: 5 },
        { group: "O-", donor: "DN-1104", days: 12 },
        { group: "AB+", donor: "DN-1155", days: 2 },
        { group: "A-", donor: "DN-1129", days: 40 },
      ];
      state.inventory = sample.map((s,i) => ({
        unitId: uid("UNIT-"),
        rfid: uid("RFID-"),
        group: s.group,
        donor: s.donor,
        collected: addDays(today, -2 - (i*2)),
        expiry: addDays(today, s.days),
        status: "stored"
      }));
    }

    function toast(msg) {
      const el = $('#toast');
      el.textContent = msg; el.style.display = 'block';
      setTimeout(()=> el.style.display='none', 2600);
    }

    function audit(action, details="") {
      state.audits.unshift({ time: now(), actor: state.actor?.id || '-', action, details });
      renderAudits();
    }

    function statusForUnit(u) {
      const t = now();
      const d = (new Date(u.expiry) - t) / (1000*60*60*24);
      if (d < 0) return { label: 'Expired', cls: 'bad' };
      if (d <= 3) return { label: 'Expiring', cls: 'warn' };
      return { label: 'OK', cls: 'good' };
    }

    function renderDashboard() {
      const groups = state.inventory.reduce((acc,u)=>{ acc[u.group]=(acc[u.group]||0)+1; return acc; },{});
      $('#oPosCount').textContent = groups['O+']||0;
      $('#aPosCount').textContent = groups['A+']||0;
      $('#bPosCount').textContent = groups['B+']||0;
      $('#expiringCount').textContent = state.inventory.filter(u=>statusForUnit(u).label==='Expiring').length;
      $('#whoami').textContent = `${state.actor?.id||'-'} (${state.actor?.role||'-'})`;
    }

    function renderInventory() {
      const body = $('#invBody');
      const q = $('#searchInv').value.trim().toLowerCase();
      const fg = $('#filterGroup').value;
      const fs = $('#filterStatus').value;
      body.innerHTML = '';
      let items = state.inventory.slice();
      if (fg !== 'all') items = items.filter(u=>u.group===fg);
      if (q) items = items.filter(u => [u.unitId,u.rfid,u.donor].some(v=>String(v).toLowerCase().includes(q)) );
      items.forEach(u=>{
        const st = statusForUnit(u);
        if (fs !== 'all' && st.label.toLowerCase() !== fs) return;
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${u.unitId}</td>
          <td>${u.rfid}</td>
          <td>${u.group}</td>
          <td>${u.donor}</td>
          <td>${fmtYMD(u.collected)}</td>
          <td>${fmtYMD(u.expiry)}</td>
          <td><span class="pill ${st.cls}"><span class="dot"></span>${st.label}</span></td>
          <td>
            <button class="btn btn-ghost" data-action="view" data-id="${u.unitId}">View</button>
            <button class="btn btn-danger" data-action="discard" data-id="${u.unitId}">Discard</button>
          </td>`;
        body.appendChild(tr);
      });
    }

    function renderFilters() {
      const sel = $('#filterGroup');
      sel.innerHTML = '<option value="all">All</option>' + BLOOD_GROUPS.map(g=>`<option value="${g}">${g}</option>`).join('');
      const pg = $('#patientGroup');
      pg.innerHTML = BLOOD_GROUPS.map(g=>`<option value="${g}">${g}</option>`).join('');
    }

    function renderAudits() {
      const body = $('#auditBody');
      body.innerHTML = state.audits.map(a=>
        `<tr><td>${fmtDate(a.time)}</td><td>${a.actor}</td><td>${a.action}</td><td>${a.details}</td></tr>`
      ).join('');
    }

    function showScreen(id) {
      $$('#screenContainer > .card').forEach(s=>s.classList.add('hidden'));
      $(`#screen-${id}`).classList.remove('hidden');
      $$('#sideNav a').forEach(a=> a.classList.toggle('active', a.dataset.screen===id));
    }

    function updateClock() {
      $('#clock').textContent = new Date().toLocaleString();
    }

    // ====== Biometric & Auth (Simulated) ======
    function biometricScan() {
      // Simulate a success 85% of the time
      const ok = Math.random() < 0.85;
      return new Promise((res)=> setTimeout(()=> res(ok), 800));
    }

    async function doLoginBiometric() {
      const id = $('#staffId').value.trim() || uid('BB-');
      const role = $('#role').value;
      toast('Scanning fingerprint…');
      const ok = await biometricScan();
      if (!ok) { toast('Biometric failed. Use passcode fallback.'); audit('auth_fail', 'Biometric mismatch'); return; }
      state.signedIn = true; state.actor = { id, role };
      $('#logoutBtn').disabled = false;
      $('#loginScreen').classList.add('hidden');
      $('#app').classList.remove('hidden');
      audit('login', 'Biometric success');
      renderDashboard(); renderInventory(); renderAudits();
      toast('Welcome ' + id);
    }

    function openPassModal(open=true) {
      $('#modalBack').style.display = open ? 'flex' : 'none';
      $('#modalBack').setAttribute('aria-hidden', String(!open));
      if (open) $('#passcode').focus();
    }

    function verifyPasscode() {
      const code = $('#passcode').value.trim();
      if (code === '123456') {
        const id = $('#staffId').value.trim() || uid('BB-');
        const role = $('#role').value;
        state.signedIn = true; state.actor = { id, role };
        $('#logoutBtn').disabled = false;
        $('#loginScreen').classList.add('hidden');
        $('#app').classList.remove('hidden');
        audit('login', 'Passcode fallback');
        renderDashboard(); renderInventory(); renderAudits();
        openPassModal(false); toast('Welcome ' + id);
      } else {
        toast('Invalid passcode');
        audit('auth_fail', 'Incorrect passcode');
      }
    }

    // ====== RFID Sim (Lookup or Create) ======
    function findByRFID(tag) { return state.inventory.find(u=>u.rfid===tag); }

    function showRFIDDetails(u) {
      const body = $('#rfidDetails');
      if (!u) { body.innerHTML = '<tr><td colspan="2" style="color:var(--muted)">Not found.</td></tr>'; return; }
      const st = statusForUnit(u);
      body.innerHTML = `
        <tr><td>Unit ID</td><td>${u.unitId}</td></tr>
        <tr><td>RFID</td><td>${u.rfid}</td></tr>
        <tr><td>Group</td><td>${u.group}</td></tr>
        <tr><td>Donor</td><td>${u.donor}</td></tr>
        <tr><td>Collected</td><td>${fmtYMD(u.collected)}</td></tr>
        <tr><td>Expiry</td><td>${fmtYMD(u.expiry)}</td></tr>
        <tr><td>Status</td><td><span class="pill ${st.cls}"><span class="dot"></span>${st.label}</span></td></tr>`;
    }

    function generateUnit() {
      const g = BLOOD_GROUPS[Math.floor(Math.random()*BLOOD_GROUPS.length)];
      const nu = {
        unitId: uid('UNIT-'),
        rfid: uid('RFID-'),
        group: g,
        donor: uid('DN-'),
        collected: addDays(now(), -Math.floor(Math.random()*5)),
        expiry: addDays(now(), 5 + Math.floor(Math.random()*40)),
        status: 'stored'
      };
      state.inventory.unshift(nu);
      audit('rfid_register', `${nu.rfid} → ${nu.unitId} (${nu.group})`);
      renderInventory(); renderDashboard();
      showRFIDDetails(nu);
      toast('New unit registered via RFID');
    }

    // ====== Issue Flow ======
    let pendingIssue = null;

    function findCompatible(group) {
      const allowed = new Set(COMPATIBILITY[group] || []);
      const candidates = state.inventory.filter(u=> allowed.has(u.group) && statusForUnit(u).label !== 'Expired');
      // FIFO by collected date (oldest first), then earliest expiry
      candidates.sort((a,b)=> new Date(a.collected)-new Date(b.collected) || new Date(a.expiry)-new Date(b.expiry));
      return candidates[0];
    }

    function selectForIssue(u, patientId, patientGroup) {
      pendingIssue = { unit: u, patientId, group: patientGroup };
      $('#selectedUnit').innerHTML = `
        <div class="row"><span class="pill"><span class="dot"></span>Unit</span><strong>${u.unitId}</strong></div>
        <p style="margin:8px 0; color:var(--muted)">RFID: ${u.rfid} · Group: ${u.group} · Expiry: ${fmtYMD(u.expiry)}</p>
        <p>Patient <strong>${patientId}</strong> requires <strong>${patientGroup}</strong></p>`;
      $('#confirmIssue').disabled = false;
      $('#cancelIssue').disabled = false;
    }

    function commitIssue() {
      if (!pendingIssue) return;
      const { unit, patientId, group } = pendingIssue;
      unit.status = 'issued';
      audit('issue', `${unit.unitId} → ${patientId} (req ${group})`);
      state.inventory = state.inventory.filter(u=>u.unitId!==unit.unitId);
      renderInventory(); renderDashboard();
      toast('Unit issued successfully');
      pendingIssue = null; $('#selectedUnit').textContent = 'No unit selected';
      $('#confirmIssue').disabled = true; $('#cancelIssue').disabled = true;
    }

    // ====== Event Wiring ======
    function wireEvents() {
      // Topbar
      $('#logoutBtn').addEventListener('click', ()=>{ state = { signedIn:false, actor:null, inventory: state.inventory, audits: state.audits }; location.reload(); });

      // Login
      $('#biometricBtn').addEventListener('click', doLoginBiometric);
      $('#fallbackBtn').addEventListener('click', ()=> openPassModal(true));
      $('#cancelPass').addEventListener('click', ()=> openPassModal(false));
      $('#confirmPass').addEventListener('click', verifyPasscode);
      window.addEventListener('keydown', (e)=>{
        if ($('#loginScreen').classList.contains('hidden')) return;
        if (e.key.toLowerCase()==='b') doLoginBiometric();
        if (e.key.toLowerCase()==='f') toast('Biometric failed (simulated). Use passcode.');
      });

      // Sidebar nav
      $$('#sideNav a').forEach(a=> a.addEventListener('click', (e)=>{ e.preventDefault(); showScreen(a.dataset.screen); }));
      $$('[data-screen-jump]').forEach(b=> b.addEventListener('click', ()=> showScreen(b.dataset.screenJump)));

      // RFID
      $('#btnScan').addEventListener('click', ()=>{
        const tag = $('#rfidInput').value.trim();
        if (!tag) { toast('Enter a tag ID to emulate.'); return; }
        const unit = findByRFID(tag);
        if (unit) { showRFIDDetails(unit); audit('rfid_scan', tag + ' found'); toast('RFID found'); }
        else { showRFIDDetails(null); audit('rfid_scan_miss', tag + ' not registered'); toast('RFID not registered'); }
      });
      $('#btnGenerate').addEventListener('click', generateUnit);

      // Inventory actions
      $('#searchInv').addEventListener('input', renderInventory);
      $('#filterGroup').addEventListener('change', renderInventory);
      $('#filterStatus').addEventListener('change', renderInventory);
      $('#screen-inventory').addEventListener('click', (e)=>{
        const btn = e.target.closest('button[data-action]'); if (!btn) return;
        const unit = state.inventory.find(u=>u.unitId===btn.dataset.id);
        if (!unit) return;
        if (btn.dataset.action==='view') { showScreen('rfid'); showRFIDDetails(unit); $('#rfidInput').value = unit.rfid; }
        if (btn.dataset.action==='discard') { if (confirm('Discard this unit?')) { audit('discard', unit.unitId); state.inventory = state.inventory.filter(u=>u.unitId!==unit.unitId); renderInventory(); renderDashboard(); } }
      });

      // Issue flow
      $('#findMatch').addEventListener('click', ()=>{
        const pid = $('#patientId').value.trim();
        const grp = $('#patientGroup').value;
        if (!pid) { toast('Enter Patient ID'); return; }
        if ($('#crossmatch').value !== 'compatible') { toast('Crossmatch incompatible. Cannot issue.'); audit('issue_blocked', 'crossmatch incompatible'); return; }
        const u = findCompatible(grp);
        if (!u) { toast('No compatible unit available'); audit('issue_fail', `no match for ${grp}`); return; }
        selectForIssue(u, pid, grp);
      });
      $('#confirmIssue').addEventListener('click', commitIssue);
      $('#cancelIssue').addEventListener('click', ()=>{ pendingIssue=null; $('#selectedUnit').textContent='No unit selected'; $('#confirmIssue').disabled=true; $('#cancelIssue').disabled=true; });

      // Settings
      $('#enforceBiometric').addEventListener('change', (e)=>{ toast('Biometric enforcement ' + (e.target.checked?'ON':'OFF')); });

      // Clock
      updateClock(); setInterval(updateClock, 1000);
    }

    // ====== Init ======
    (function init(){
      seedInventory(); renderFilters(); wireEvents(); renderInventory();
    })();
  </script>

</body>
</html>

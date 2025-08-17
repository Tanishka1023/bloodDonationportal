<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Real-Time Blood Inventory Tracking</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f8f9fa;
  margin: 0;
  padding: 0;
}

/* Header */
header {
  background: #c0392b;
  color: white;
  padding: 15px;
  text-align: center;
  font-size: 1.5rem;
  font-weight: bold;
}

/* Dashboard Container */
.inventory-container {
  max-width: 900px;
  margin: 30px auto;
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Table Styling */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

th, td {
  border: 1px solid #ddd;
  text-align: center;
  padding: 10px;
}

th {
  background: #e74c3c;
  color: white;
}

tr:nth-child(even) {
  background: #f9f9f9;
}

.status-low {
  color: red;
  font-weight: bold;
}

.status-ok {
  color: green;
  font-weight: bold;
}

/* Alerts */
.alert-box {
  background: #fff3cd;
  padding: 10px;
  border-radius: 6px;
  margin-top: 15px;
  border-left: 5px solid #ffc107;
  display: none;
}

/* Footer Note */
.footer-note {
  text-align: center;
  margin-top: 20px;
  color: #777;
  font-size: 0.9rem;
}

/* Floating + Button */
.floating-btn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: #e74c3c;
  color: white;
  border: none;
  border-radius: 50%;
  font-size: 30px;
  width: 55px;
  height: 55px;
  cursor: pointer;
  text-align: center;
  line-height: 55px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  text-decoration: none;
}

.floating-btn:hover {
  background: #c0392b;
}
</style>
</head>
<body>

<header>
  🩸 Real-Time Blood Inventory Tracking System
</header>

<div class="inventory-container">
  <h2>Current Stock Levels</h2>
  <table id="inventory-table">
    <thead>
      <tr>
        <th>Blood Group</th>
        <th>Units Available</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <!-- Data will be populated by JavaScript -->
    </tbody>
  </table>

  <div id="alert-box" class="alert-box">
    ⚠️ Alert: Some blood groups are running low. Please request donations urgently.
  </div>

  <div class="footer-note">
    * Data updates automatically every few seconds.
  </div>
</div>

<!-- Floating Button to Admin Page -->
<a href="admin.php" class="floating-btn">+</a>

<script>
// Sample Blood Stock Data (Simulated)
let inventoryData = [
  { group: "A+", units: 15 },
  { group: "A-", units: 4 },
  { group: "B+", units: 12 },
  { group: "B-", units: 3 },
  { group: "O+", units: 20 },
  { group: "O-", units: 2 },
  { group: "AB+", units: 6 },
  { group: "AB-", units: 1 }
];

// Function to Render Table
function renderInventory() {
  const tableBody = document.querySelector("#inventory-table tbody");
  tableBody.innerHTML = "";
  let lowStock = false;

  inventoryData.forEach(item => {
    let statusClass = item.units <= 5 ? "status-low" : "status-ok";
    if (item.units <= 5) lowStock = true;

    let row = `
      <tr>
        <td>${item.group}</td>
        <td>${item.units}</td>
        <td class="${statusClass}">${item.units <= 5 ? "Low Stock" : "OK"}</td>
      </tr>
    `;
    tableBody.innerHTML += row;
  });

  // Show alert if low stock
  document.getElementById("alert-box").style.display = lowStock ? "block" : "none";
}

// Function to Simulate Real-Time Updates
function updateInventory() {
  inventoryData = inventoryData.map(item => {
    let change = Math.floor(Math.random() * 3) - 1; 
    let newUnits = Math.max(0, item.units + change);
    return { ...item, units: newUnits };
  });
  renderInventory();
}

// Initial Render
renderInventory();

// Update every 5 seconds
setInterval(updateInventory, 5000);
</script>

</body>
</html>

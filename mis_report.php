<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MIS Report - Blood Donation Portal</title>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- jsPDF + html2canvas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<!-- XLSX -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
body { font-family: Arial,sans-serif; margin:0; background:#f8f9fa; }
header { background:#b30000; color:#fff; padding:15px; text-align:center; font-size:24px; }
.container { padding:20px; }
.section { background:#fff; padding:20px; margin-bottom:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
.section h2 { color:#b30000; margin-bottom:10px; }
table { width:100%; border-collapse: collapse; margin-top:10px; }
table, th, td { border:1px solid #ddd; padding:8px; text-align:center; }
th { background:#b30000; color:#fff; }
.chart-container { position:relative; height:300px; width:100%; margin-top:15px; }
.export-buttons { text-align:right; margin-bottom:15px; }
.export-buttons button { background:#b30000; color:#fff; border:none; padding:10px 15px; margin-left:5px; border-radius:5px; cursor:pointer; }
.export-buttons button:hover { background:#800000; }
@media (max-width:768px){ header{font-size:20px;} .section{padding:15px;} table,th,td{font-size:12px;} }
</style>
</head>
<body>
<header>MIS Report - Blood Donation Portal</header>
<div class="container" id="misReport">
  <div class="export-buttons">
    <button onclick="printPage()">🖨 Print</button>
    <button onclick="exportPDF()">📄 Export PDF</button>
    <button onclick="exportExcel()">📊 Export Excel</button>
  </div>

  <!-- Donation Statistics -->
  <div class="section">
    <h2>Donation Statistics</h2>
    <table id="donationStats">
      <tr><th>Total Donors</th><th>Total Donations</th><th>Blood Collected (Units)</th><th>Average Donation Rate</th></tr>
      <tr><td>1500</td><td>3200</td><td>4500</td><td>75 Donations/Month</td></tr>
    </table>
  </div>

  <!-- Blood Stock Report -->
  <div class="section">
    <h2>Blood Stock Report</h2>
    <table id="bloodStock">
      <tr><th>Blood Group</th><th>Available Units</th><th>Status</th></tr>
      <tr><td>A+</td><td>120</td><td>Normal</td></tr>
      <tr><td>O-</td><td>15</td><td style="color:red;">Critical Low</td></tr>
      <tr><td>B+</td><td>90</td><td>Normal</td></tr>
      <tr><td>AB-</td><td>25</td><td>Low</td></tr>
    </table>
    <div class="chart-container"><canvas id="bloodStockChart"></canvas></div>
  </div>

  <!-- Donor Insights -->
  <div class="section">
    <h2>Donor Insights</h2>
    <table id="donorInsights">
      <tr><th>Category</th><th>Count</th></tr>
      <tr><td>Active Donors</td><td>850</td></tr>
      <tr><td>Inactive Donors</td><td>650</td></tr>
      <tr><td>Repeat Donors</td><td>450</td></tr>
      <tr><td>First-time Donors</td><td>1050</td></tr>
    </table>
    <div class="chart-container"><canvas id="donorInsightsChart"></canvas></div>
  </div>

  <!-- Requests & Fulfillment -->
  <div class="section">
    <h2>Requests & Fulfillment</h2>
    <table id="requests">
      <tr><th>Total Requests</th><th>Fulfilled</th><th>Pending</th><th>Emergency Cases</th></tr>
      <tr><td>500</td><td>450</td><td>50</td><td>20</td></tr>
    </table>
    <div class="chart-container"><canvas id="requestsChart"></canvas></div>
  </div>
</div>

<script>
// Charts
new Chart(document.getElementById("bloodStockChart"), {
  type: "bar",
  data: {
    labels: ["A+", "O-", "B+", "AB-"],
    datasets: [{
      label: "Available Units",
      data: [120, 15, 90, 25],
      backgroundColor: ["#e74c3c","#3498db","#2ecc71","#f1c40f"]
    }]
  }
});
new Chart(document.getElementById("donorInsightsChart"), {
  type: "pie",
  data: {
    labels: ["Active","Inactive","Repeat","First-time"],
    datasets: [{data:[850,650,450,1050], backgroundColor:["#e74c3c","#3498db","#2ecc71","#f1c40f"]}]
  }
});
new Chart(document.getElementById("requestsChart"), {
  type: "doughnut",
  data: {
    labels: ["Fulfilled","Pending","Emergency"],
    datasets: [{data:[450,50,20], backgroundColor:["#2ecc71","#e67e22","#e74c3c"]}]
  }
});

// Print
function printPage(){ window.print(); }

// Export PDF using html2canvas + jsPDF
async function exportPDF(){
  const { jsPDF } = window.jspdf;
  const element = document.getElementById("misReport");
  const canvas = await html2canvas(element, { scale:2 });
  const imgData = canvas.toDataURL("image/png");
  const pdf = new jsPDF("p","pt","a4");
  const pdfWidth = pdf.internal.pageSize.getWidth();
  const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
  pdf.addImage(imgData,'PNG',0,0,pdfWidth,pdfHeight);
  pdf.save("MIS_Report.pdf");
}

// Export Excel
function exportExcel(){
  let wb = XLSX.utils.book_new();
  document.querySelectorAll("table").forEach((table,index)=>{
    let ws = XLSX.utils.table_to_sheet(table);
    XLSX.utils.book_append_sheet(wb,ws,"Sheet"+(index+1));
  });
  XLSX.writeFile(wb,"MIS_Report.xlsx");
}
</script>
</body>
</html>

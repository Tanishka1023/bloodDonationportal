<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - Update Inventory</title>
<style>
body { font-family: Arial; background: #f9f9f9; padding: 20px; }
h1 { text-align: center; }
form { width: 50%; margin: auto; background: white; padding: 20px; border-radius: 8px; }
input, select { width: 100%; padding: 10px; margin: 10px 0; }
button { background: #e74c3c; color: white; padding: 10px; border: none; width: 100%; }
table { width: 80%; margin: auto; border-collapse: collapse; margin-top: 20px; }
th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
th { background: #c0392b; color: white; }
</style>
</head>
<body>

<h1>Admin Panel - Update Blood Inventory</h1>
<form method="POST" action="update.php">
    <label>Select Blood Group:</label>
    <select name="blood_group">
        <?php
        $result = $conn->query("SELECT * FROM inventory");
        while($row = $result->fetch_assoc()) {
            echo "<option value='{$row['blood_group']}'>{$row['blood_group']}</option>";
        }
        ?>
    </select>

    <label>Enter New Units:</label>
    <input type="number" name="units" required>

    <button type="submit">Update Inventory</button>
</form>

<h2 style="text-align:center;">Current Inventory</h2>
<table>
<tr><th>Blood Group</th><th>Units</th><th>Last Updated</th></tr>
<?php
$result = $conn->query("SELECT * FROM inventory");
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['blood_group']}</td>
        <td>{$row['units']}</td>
        <td>{$row['last_updated']}</td>
    </tr>";
}
?>
</table>

</body>
</html>

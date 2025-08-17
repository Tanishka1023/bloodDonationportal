<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Request Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    h2 {
      text-align: center;
      color: #b30000;
      margin-bottom: 25px;
    }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    button {
      width: 100%;
      background-color: #b30000;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #800000;
    }

    .message {
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
    }

    .success { color: green; }
    .error { color: red; }
  </style>
</head>
<body>

<div class="container">
  <h2>Request Blood</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="phone" placeholder="Phone Number" required>

    <select name="blood_group" required>
      <option value="">Select Blood Group</option>
      <option value="A+">A+</option>
      <option value="A-">A-</option>
      <option value="B+">B+</option>
      <option value="B-">B-</option>
      <option value="O+">O+</option>
      <option value="O-">O-</option>
      <option value="AB+">AB+</option>
      <option value="AB-">AB-</option>
    </select>

    <input type="number" name="quantity" placeholder="Quantity (in units)" required>
    <textarea name="reason" placeholder="Reason for Request" required></textarea>

    <button type="submit" name="submit">Submit Request</button>
  </form>

  <?php
  if (isset($_POST['submit'])) {
    // MySQL connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "blood_donor";

    // Step 1: Connect to MySQL server
    $conn = new mysqli($servername, $username, $password);
    if ($conn->connect_error) {
      die("<div class='message error'>Connection failed: " . $conn->connect_error . "</div>");
    }

    // Step 2: Create DB if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->select_db($dbname);

    // Step 3: Create table if not exists
    $conn->query("CREATE TABLE IF NOT EXISTS blood_requests (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      email VARCHAR(100) NOT NULL,
      phone VARCHAR(20) NOT NULL,
      blood_group VARCHAR(10) NOT NULL,
      quantity INT NOT NULL,
      reason TEXT NOT NULL,
      request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Step 4: Insert data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $blood_group = $conn->real_escape_string($_POST['blood_group']);
    $quantity = (int)$_POST['quantity'];
    $reason = $conn->real_escape_string($_POST['reason']);

    $sql = "INSERT INTO blood_requests (name, email, phone, blood_group, quantity, reason)
            VALUES ('$name', '$email', '$phone', '$blood_group', $quantity, '$reason')";

    if ($conn->query($sql)) {
      echo "<div class='message success'>✅ Blood request submitted successfully!</div>";
      echo "<script>
              // Show the 'OK' popup with a confirmation message
              alert('Your blood request was successfully submitted!');
              // Redirect to index.html after pressing OK
              window.location.href = 'index.php';
            </script>";
    } else {
      echo "<div class='message error'>❌ Error: " . $conn->error . "</div>";
    }

    $conn->close();
  }
  ?>
</div>

</body>
</html>
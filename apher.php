<?php
// PHP Form Handling
$host = 'localhost';
$db = 'blood_bank1';
$user = 'root';
$pass = ''; // Set your MySQL password here

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $full_name = $_POST['full_name'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $blood_type = $_POST['blood_type'];
  $contact_number = $_POST['contact_number'];
  $email = $_POST['email'];
  $donation_date = $_POST['donation_date'];
  $donation_type = $_POST['donation_type'];
  $comments = $_POST['comments'];

  $stmt = $conn->prepare("INSERT INTO apheresis_donors (full_name, age, gender, blood_type, contact_number, email, donation_date, donation_type, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sisssssss", $full_name, $age, $gender, $blood_type, $contact_number, $email, $donation_date, $donation_type, $comments);

  if ($stmt->execute()) {
    $success = "Apheresis donation recorded successfully!";
  } else {
    $error = "Error: " . $stmt->error;
  }

  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Apheresis Donation Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f6f7fb;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 700px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    h1 {
      text-align: center;
      color: #d32f2f;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin: 12px 0 5px;
      font-weight: bold;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background: #d32f2f;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background: #b71c1c;
    }
    .message {
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
    }
    .success {
      background-color: #c8e6c9;
      color: #256029;
    }
    .error {
      background-color: #ffcdd2;
      color: #b71c1c;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Apheresis Donation Form</h1>

    <?php if ($success): ?>
      <div class="message success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <label>Full Name:</label>
      <input type="text" name="full_name" required>

      <label>Age:</label>
      <input type="number" name="age" required>

      <label>Gender:</label>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>

      <label>Blood Type:</label>
      <select name="blood_type" required>
        <option value="">Select Blood Type</option>
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select>

      <label>Contact Number:</label>
      <input type="text" name="contact_number" required>

      <label>Email Address:</label>
      <input type="email" name="email" required>

      <label>Donation Date:</label>
      <input type="date" name="donation_date" required>

      <label>Donation Type:</label>
      <select name="donation_type" required>
        <option value="">Select Type</option>
        <option value="Platelets">Platelets</option>
        <option value="Plasma">Plasma</option>
        <option value="Double Red Cells">Double Red Cells</option>
      </select>

      <label>Additional Comments:</label>
      <textarea name="comments" rows="4"></textarea>

      <button type="submit">Submit Donation</button>
    </form>
  </div>
</body>
</html>
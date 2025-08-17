<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blood_donor";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showModal = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = $_POST['name'];
    $age         = $_POST['age'];
    $gender      = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone       = $_POST['phone'];
    $email       = $_POST['email'];
    $address     = $_POST['address'];
    $history     = $_POST['history'];

    $sql = "INSERT INTO blood_requests (full_name, age, gender, blood_group, phone, email, address, history)
            VALUES ('$name', '$age', '$gender', '$blood_group', '$phone', '$email', '$address', '$history')";

    if ($conn->query($sql) === TRUE) {
        $showModal = true;
    } else {
        $errorMessage = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
        }

        .container {
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px #aaa;
        }

        h2 {
            text-align: center;
            color: #d80027;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            margin-top: 20px;
            background-color: #d80027;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #b3001b;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 400px;
            text-align: center;
        }

        .modal-content button {
            padding: 10px 20px;
            background-color: #d80027;
            color: white;
            border: none;
            cursor: pointer;
        }

        .modal-content button:hover {
            background-color: #b3001b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Blood Donor Registration</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="message" style="color: red;"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Full Name</label>
        <input type="text" name="name" required>

        <label for="age">Age</label>
        <input type="number" name="age" required>

        <label for="gender">Gender</label>
        <select name="gender" required>
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label for="blood_group">Blood Group</label>
        <select name="blood_group" required>
            <option value="">Select</option>
            <option>A+</option>
            <option>A-</option>
            <option>B+</option>
            <option>B-</option>
            <option>AB+</option>
            <option>AB-</option>
            <option>O+</option>
            <option>O-</option>
        </select>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" required>

        <label for="address">Address</label>
        <textarea name="address" required></textarea>

        <label for="history">Medical History (optional)</label>
        <textarea name="history"></textarea>

        <input type="submit" value="Register Donor">
    </form>
</div>

<!-- Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <p>Donor Registered Successfully!</p>
        <button onclick="redirectToCertificate()">OK</button>
    </div>
</div>

<script>
    function redirectToCertificate() {
        window.location.href = 'certificate.php'; // Redirect to certificate page
    }

    <?php if ($showModal): ?>
        document.getElementById('successModal').style.display = 'block';
    <?php endif; ?>
</script>

</body>
</html>

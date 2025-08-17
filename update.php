<?php
include 'db.php';

if (isset($_POST['blood_group']) && isset($_POST['units'])) {
    $bg = $_POST['blood_group'];
    $units = (int) $_POST['units'];

    $stmt = $conn->prepare("UPDATE inventory SET units = ? WHERE blood_group = ?");
    $stmt->bind_param("is", $units, $bg);

    if ($stmt->execute()) {
        header("Location: admin.php");
    } else {
        echo "Error updating record.";
    }
}
?>

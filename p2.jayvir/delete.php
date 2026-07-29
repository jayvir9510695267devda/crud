<?php
$conn = mysqli_connect("localhost","root","","student");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// DELETE LOGIC
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM studentdata WHERE stu_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Record Deleted Successfully'); window.location='display.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

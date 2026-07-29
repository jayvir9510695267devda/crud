<?php
$con = new mysqli("localhost", "root", "");

if ($con->connect_error) {
    die("Connection Failed: " . $con->connect_error);
}

$con->query("CREATE DATABASE IF NOT EXISTS student");
$con->select_db("student");

$con->query("CREATE TABLE IF NOT EXISTS studentdata (
    stu_id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stu_name VARCHAR(30) NOT NULL,
    stu_email VARCHAR(50) NOT NULL,
    stu_dob DATE NOT NULL,
    stu_gender VARCHAR(10) NOT NULL,
    stu_mobile VARCHAR(10) NOT NULL
)");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $dob    = $_POST['dob'];
    $gender = $_POST['gender'];
    $mobile = $_POST['mobile'];

    $sql = "INSERT INTO studentdata 
    (stu_name, stu_email, stu_dob, stu_gender, stu_mobile)
    VALUES 
    ('$name', '$email', '$dob', '$gender', '$mobile')";

    if ($con->query($sql) === TRUE) {
        echo "TABLE CREATED ";
    } else {
        echo "Insert Error: " . $con->error;
    }
}

$con->close();
?>
<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $dbname
);

if (!$conn) {

    die("Connection Failed: " . mysqli_connect_error());

}


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $old_id = $_POST['old_id'];

    $new_name = $_POST['new_name'];

    $new_email = $_POST['new_email'];

    $new_dob = $_POST['new_dob'];

    $new_gender = $_POST['new_gender'];

    $new_mobile = $_POST['new_mobile'];

 
    $old_id = mysqli_real_escape_string(
        $conn,
        $old_id
    );

    $new_name = mysqli_real_escape_string(
        $conn,
        $new_name
    );

    $new_email = mysqli_real_escape_string(
        $conn,
        $new_email
    );

    $new_dob = mysqli_real_escape_string(
        $conn,
        $new_dob
    );

    $new_gender = mysqli_real_escape_string(
        $conn,
        $new_gender
    );

    $new_mobile = mysqli_real_escape_string(
        $conn,
        $new_mobile
    );


    $sql = "UPDATE studentdata SET

            stu_name='$new_name',

            stu_email='$new_email',

            stu_dob='$new_dob',

            stu_gender='$new_gender',

            stu_mobile='$new_mobile'

            WHERE stu_id='$old_id'";


    if (mysqli_query($conn, $sql)) {


        if (mysqli_affected_rows($conn) > 0) {

            echo "<h2>Student Details Updated Successfully!</h2>";

        }

        else {

            echo "<h2>Old id Number Not Found!</h2>";

        }


    }

    else {

        echo "Update Error: " . mysqli_error($conn);

    }


}


mysqli_close($conn);

?>
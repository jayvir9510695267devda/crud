<?php

$conn = mysqli_connect("localhost", "root", "", "student");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM studentdata");

echo "<h1 style='text-align:center;'>Registered Users</h1>";

if (mysqli_num_rows($result) > 0) {

echo "<style>
table { border-collapse: collapse; margin:auto; }
th { background:#333; color:white; }
button { padding:5px 10px; border:none; border-radius:5px; cursor:pointer; }
.edit { background:blue; color:white; }
.delete { background:red; color:white; }
</style>";

echo "<table border='1' cellpadding='10'>
<tr>
<th>ID</th>
<th>Name</th>
<th>DOB</th>
<th>Gender</th>
<th>Mobile</th>
<th>Email</th>
<th>Action</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>".$row['stu_id']."</td>
    <td>".$row['stu_name']."</td>
    <td>".$row['stu_dob']."</td>
    <td>".$row['stu_gender']."</td>
    <td>".$row['stu_mobile']."</td>
    <td>".$row['stu_email']."</td>
    <td>
 
      
          
        <form action='delete.php' method='GET' style='display:inline;' onsubmit=\"return confirm('Delete this record?');\">
            <input type='hidden' name='id' value='".$row['stu_id']."'>
            <button class='delete'>Delete</button>
        </form>

    </td>
    </tr>";
}

echo "</table>";

} else {
    echo "<p style='text-align:center;'>No data found</p>";
}

mysqli_close($conn);
?>
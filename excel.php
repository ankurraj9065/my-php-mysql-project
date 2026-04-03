<?php
require 'connection.php';


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=users_data.xls");


echo "<table border='1'>";
echo "<tr style='background-color:green; color:white;'>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone No</th>
      </tr>";

$result = mysqli_query($conn, "SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone_no']}</td>
          </tr>";
}

echo "</table>";

?>
<?php
require 'connection.php';


$id = $_GET['id'];


$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>


<form method="POST">
    Id: <input type="text" name="id" value="<?php echo $row['id']; ?>">
    Name:<input type="text" name="name" value="<?php echo $row['name']; ?>">
    Email:<input type="email" name="email" value="<?php echo $row['email']; ?>">
    Phone: <input type="phone" name="phone" value="<?php echo $row['phone']; ?>">
    <button type="submit" name="update">Update</button>
</form>

<?php

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE users SET
     name='$name', email='$email',
     phone='$phone' WHERE id=$id");

    header("Location:form.php");
}
?>

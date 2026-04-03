<?php
require 'connection.php';
if(isset($_POST['submit'])) {

    $name  = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone =isset($_POST['phone'])? $_POST['phone'] : '' ;


    if(strlen($name) < 3){
        echo "Name must be at least 3 characters";
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Invalid Email";
        exit;
    }

    if(!preg_match("/^[0-9]{10}$/", $phone)){
        echo "Phone must be 10 digits";
        exit;
    }

  
    $query = "INSERT INTO users (name,email,phone) 
              VALUES ('$name','$email','$phone')";
    mysqli_query($conn, $query);

   
    require('mail.php');
}


?>

<!DOCTYPE html>
<html>
<head>

    <style>
        
input[name="search"] {
    padding: 8px;
    width: 200px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form button {
    padding: 8px 12px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
}
</style>


    <form method="GET">
    <input type="text" name="search" placeholder="Search name/email..."
        value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">
    <button type="submit">Search</button>
</form>
    <title>Form + Excel View</title>

    <style>
     .pdf-btn {
    background-color: red;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
}

.excel-btn {
    background-color: green;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
    margin-left: 10px;
}
   td a {
    display: inline-block;
    padding: 5px 10px;
    margin: 2px;
    font-size: 12px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}

.edit {
    background-color: #3498db;
}


.delete {
    background-color: #e74c3c;
}


.mail {
    background-color: #2ecc71;
}


td a:hover {
    transform: scale(1.1);
    opacity: 0.9;
}

        body {
            font-family: Arial;
        }

        form {
            margin-bottom: 20px;
        }

        input {
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 8px 15px;
            background: green;
            color: white;
            border: none;
        }

        table {
            width: 80%;
            border-collapse: collapse;
        }

        th {
            background: #4CAF50;
            color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

<h2>Add User</h2>


<form method="POST">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    Phone: <input type="text" name="phone" required>

    <button type="submit" name="submit">Submit</button>
</form>

<h2>Data (Excel View)</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone_no</th>
        <th>Action</th>
    </tr>

<?php

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($conn, 
        "SELECT * FROM users 
         WHERE name LIKE '%$search%' 
         oR id LIKE '%search%'
         OR email LIKE '%$search%' 
         OR phone_no LIKE '%$search%'");
} else {
    $result = mysqli_query($conn, "SELECT * FROM users");
}
?>
<?php
while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>

    <td>
        <a href="update.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
        <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete">Delete</a>
        <a href="mail.php?id=<?php echo $row['id']; ?>" class="mail">Mail</a>
    </td>
    </tr>

<?php } ?>

</table>
<div style="margin-top:20px;">
    <a href="pdf.php" class="pdf-btn">DOWNLOAD PDF </a>

     <a href="excel.php" class="excel-btn">DOWNLOAD excel </a>
</div>
</body>
</html>
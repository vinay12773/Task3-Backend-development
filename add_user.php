<?php
include 'config.php';

if($_SESSION['role'] != 1){
    die("Only Admin Allowed!");
}

if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi",$name,$email,$password,$role);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    Role:
    <select name="role">
        <option value="1">Admin</option>
        <option value="2">User</option>
    </select>
    <button name="add">Add</button>
</form>

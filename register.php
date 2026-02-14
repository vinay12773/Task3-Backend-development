<?php
include 'config.php';

if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi",$name,$email,$password,$role);
    $stmt->execute();

    echo "Registered Successfully!";
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>

    Role:
    <select name="role">
        <option value="1">Admin</option>
        <option value="2">User</option>
    </select>

    <button type="submit" name="register">Register</button>
</form>

<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$result = $conn->query("SELECT users.*, roles.role_name 
FROM users 
JOIN roles ON users.role_id = roles.id");
?>

<a href="logout.php">Logout</a>
<a href="add_user.php">Add User</a>

<table border="1">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['role_name'] ?></td>
<td>
<a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a>
<a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>

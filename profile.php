<?php
include 'config.php';

$id = $_SESSION['user_id'];

if(isset($_POST['update'])) {

    $name = $_POST['name'];

    if($_FILES['profile_pic']['name']) {

        $file = $_FILES['profile_pic'];
        $allowed = ['image/jpeg','image/png'];

        if(in_array($file['type'],$allowed) && $file['size'] < 2000000) {

            $filename = time().$file['name'];
            move_uploaded_file($file['tmp_name'], "uploads/".$filename);

            $stmt = $conn->prepare("UPDATE users SET name=?, profile_pic=? WHERE id=?");
            $stmt->bind_param("ssi",$name,$filename,$id);
            $stmt->execute();
        }
    }

    header("Location: profile.php");
}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" value="<?= $user['name'] ?>"><br>
    Profile Pic: <input type="file" name="profile_pic"><br>

    <?php if($user['profile_pic']) { ?>
        <img src="uploads/<?= $user['profile_pic'] ?>" width="100">
    <?php } ?>

    <button name="update">Update</button>
</form>

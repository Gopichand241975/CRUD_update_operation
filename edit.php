<?php
$conn = new mysqli("localhost","root","","test_db");
$user = null;
if(isset($_GET['id'])){
    $u = $conn->prepare("SELECT fullname,email FROM users WHERE id=?");
    $u->bind_param("i", $_GET['id']);
    $u->execute();
    $res = $u->get_result();
    $user = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>
<h2>Edit Profile</h2>
<form action="save.php" method="POST">
<input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
<label>Name</label>
<input type="text" name="fullname" value="<?php echo $user['fullname']; ?>">
<label>Email</label>
<input type="email" name="email" value="<?php echo $user['email']; ?>">
<button type="submit">Update</button>
</form>
</body>
</html>

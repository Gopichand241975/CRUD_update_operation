<?php
$conn = new mysqli("localhost","root","","test_db");
if(isset($_POST['id'])){
    $q = $conn->prepare("UPDATE users SET fullname=?, email=? WHERE id=?");
    $q->bind_param("ssi", $_POST['fullname'], $_POST['email'], $_POST['id']);
    $q->execute();
    if($q->affected_rows > 0){
        echo "Profile updated successfully";
    } else {
        echo "No changes made";
    }
}
?>

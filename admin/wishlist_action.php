<?php
session_start();
$conn = new mysqli("localhost", "root", "", "tour_travel");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['uid'])) {
    echo "login_required";
    exit;
}

$uid = $_SESSION['uid'];
$pid = $_POST['pid'];

$check_sql = "SELECT * FROM wishlist WHERE uid='$uid' AND pid='$pid'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
  
    $delete_sql = "DELETE FROM wishlist WHERE uid='$uid' AND pid='$pid'";
    if ($conn->query($delete_sql) === TRUE) {
        echo "removed";
    } else {
        echo "error";
    }
} else {
   
    $insert_sql = "INSERT INTO wishlist (uid, pid) VALUES ('$uid', '$pid')";
    if ($conn->query($insert_sql) === TRUE) {
        echo "added";
    } else {
        echo "error";
    }
}

$conn->close();
?>

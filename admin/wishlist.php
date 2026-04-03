<?php
session_start();
$conn = new mysqli("localhost", "root", "", "tour_travel");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['uid'])) {
    echo "<p>You must <a href='login.php'>login</a> to view your wishlist.</p>";
    exit();
}

$uid = $_SESSION['uid'];
$sql = "SELECT p.* FROM package p, wishlist w where p.pid = w.pid and w.uid='$uid'";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Wishlist</title>
    <link rel="stylesheet" href="card1.css">
</head>
<body>

<h1 style="text-align: center;">My Wishlist</h1>

<div class="card-container">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='card'>
                <a href='book_form.php?pid={$row['pid']}'>
                    <img src='{$row['i1']}' alt='Package Image'>
                    <div class='card-content'>
                        <h3>{$row['pname']}</h3>
                        <p>Location: {$row['l1']}</p>
                        <p>Duration: {$row['d1']}</p>
                        <p>{$row['des']}</p>
                        <p class='price'>Price: ₹{$row['price']}</p>  
                    </div>
                </a>
            </div>
            ";
        }
    } else {
        echo "<p style='text-align: center;'>No wishlist items found!</p>";
    }
    ?>
</div>

</body>
</html>

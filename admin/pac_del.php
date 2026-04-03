<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>packages_delete</title>
</head>
<body>

    <?php
        include("../conn.php");

    if (isset($_GET['pid'])) {
        $pid = $_GET['pid'];

        $sql = "delete from package WHERE pid = $pid";

        if (mysqli_query($conn, $sql)) {
            echo "record delete";
            header("Location: pac_dis.php");
        } else {
            echo "error " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>


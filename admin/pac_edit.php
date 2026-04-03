<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pid = $_GET['pid'] ?? null;
if ($pid) {
    $sql = "SELECT * FROM package WHERE pid = $pid";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc() ?? die("Package not found.");
}

$cat_result = $conn->query("SELECT * FROM cat1");

if (isset($_POST['update'])) {
    $pid = $_POST['pid'];
    $cid = $_POST['cid'];
    $s1 = $_POST['s1'];
    $pname = $_POST['pname'];
    $l1 = $_POST['l1'];
    $d1 = $_POST['d1'];
    $des = $_POST['des'];
    $price = $_POST['price'];
    $i1 = $row['i1']; 

    if (!empty($_FILES["i1"]["name"])) {
        $target_dir = "upload/";
        $i1 = $target_dir . basename($_FILES["i1"]["name"]);

        if (move_uploaded_file($_FILES["i1"]["tmp_name"], $i1)) {
            if (file_exists($row['i1'])) unlink($row['i1']);
        }
    }


    $update_sql = "UPDATE package SET 
        cid='$cid', s1='$s1', pname='$pname', l1='$l1', 
        d1='$d1', des='$des', price='$price', i1='$i1' 
        WHERE pid='$pid'";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Package updated!'); window.location='pac_dis.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package</title>
</head>
<body>
    <h2>Edit Package</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="pid" value="<?= $row['pid'] ?>"><br>

        <label>Category:</label>
        <select name="cid">
            <?php while ($cat = $cat_result->fetch_assoc()) { ?>
                <option value="<?= $cat['cid'] ?>" <?= $row['cid'] == $cat['cid'] ? 'selected' : '' ?>>
                    <?= $cat['cname'] ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>Scope:</label>
        <select name="s1">
            <option value="domestic" <?= $row['s1'] == 'domestic' ? 'selected' : '' ?>>Domestic</option>
            <option value="international" <?= $row['s1'] == 'international' ? 'selected' : '' ?>>International</option>
        </select><br><br>

        <label>Package Name:</label>
        <input type="text" name="pname" value="<?= $row['pname'] ?>"><br><br>

        <label>Location:</label>
        <input type="text" name="l1" value="<?= $row['l1'] ?>"><br><br>

        <label>Duration:</label>
        <input type="text" name="d1" value="<?= $row['d1'] ?>"><br><br>

        <label>Description:</label>
        <textarea name="des"><?= $row['des'] ?></textarea><br><br>

        <label>Price:</label>
        <input type="text" name="price" value="<?= $row['price'] ?>"><br><br>

        <label>Upload Image:</label>
        <input type="file" name="i1"><br>
        <img src="<?= $row['i1'] ?>" width="100"><br><br>

        <input type="submit" name="update" value="Update Package">
    </form>
</body>
</html>

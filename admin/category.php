<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['cid']) && is_numeric($_GET['cid'])) {
    $category_id = $_GET['cid'];

    
    $cat_name_query = "SELECT name FROM cat1 WHERE cid = $category_id";
    $cat_name_result = $conn->query($cat_name_query);
    if ($cat_name_result->num_rows > 0) {
        $row = $cat_name_result->fetch_assoc(); 
        $cat_name = $row['name']; 
    } else {
        $cat_name = "Unknown";
    }
    $sql = "SELECT * FROM package WHERE cid = $category_id";
    $result = $conn->query($sql);
} else {
    echo "Invalid category.";
  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $cat_name; ?> Packages</title>
    <link rel="stylesheet" href="card1.css">
</head>
<body>
    <h1 style="text-align: center; margin-bottom: 30px;"><?php echo $cat_name; ?> Packages</h1>
    <div class="card-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='card'>
                    <div class='popup'>Click to book {$row['pname']}</div>
                    <img src='{$row['i1']}' alt='Package Image'>
                    <div class='card-content'>
                        <h3>{$row['pname']}</h3>
                        <p>Location: {$row['l1']}</p>
                        <p>Duration: {$row['d1']}</p>
                        <p>{$row['des']}</p>
                        <p class='price'>Price: ₹{$row['price']}</p>
                        <a href='book.php?pid={$row['pid']}' class='btn'>Book Now</a>
                    </div>
                </div>
                ";
            }
        } else {
            echo "<p style='text-align: center;'>No packages found for this category!</p>";
        }
        ?>
    </div>
</body>
</html>

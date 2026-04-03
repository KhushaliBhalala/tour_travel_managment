<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch package details using the package ID
if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    $sql = "SELECT * FROM package WHERE pid = $pid";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Package not found.";
        exit;
    }
} else {
    echo "No package selected.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Details</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <!-- Your header code here -->
    </header>

    <h1><?php echo $row['pname']; ?></h1>
    <div class="package-details">
        <img src="<?php echo $row['i1']; ?>" alt="Package Image">
        <p><strong>Location:</strong> <?php echo $row['l1']; ?></p>
        <p><strong>Duration:</strong> <?php echo $row['d1']; ?></p>
        <p><strong>Description:</strong> <?php echo $row['des']; ?></p>
        <p><strong>Price:</strong> ₹<?php echo $row['price']; ?></p>
    </div>

    <h2>Book this Package</h2>
    <form action="book_form.php" method="post">
        <input type="hidden" name="pid" value="<?php echo $row['pid']; ?>">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="booking_date">Booking Date:</label>
        <input type="date" id="booking_date" name="booking_date" required>

        <button type="submit">Confirm Booking</button>
    </form>

    <footer>
        <!-- Your footer code here -->
    </footer>
</body>

</html>



<?php
session_start();

$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    $sql = "SELECT * FROM package WHERE pid = $pid";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $package = $result->fetch_assoc();
    } else {
        die("Package not found.");
    }
} else {
    die("Package ID is missing.");
}

$uid = $_SESSION['uid'] ?? null; // Check if user is logged in

if ($_SERVER["REQUEST_METHOD"] == "POST" && $uid) { 
    $travel_date = $_POST['travel_date'];
    $num_people = $_POST['num_people'];
    $p_method = $_POST['p_method'];

    if (empty($travel_date) || empty($num_people) || empty($p_method)) {
        echo "All fields are required!";
    } else {
        $total_price = $package['price'] * $num_people;

        $booking_sql = "INSERT INTO bookings (uid, pid, travel_date, num_people, total_price, status) 
                        VALUES ($uid, $pid, '$travel_date', $num_people, $total_price, 'confirmed')";

        if ($conn->query($booking_sql) === TRUE) {
            $booking_id = $conn->insert_id;

            $payment_sql = "INSERT INTO payments (booking_id, uid, amount, p_status, p_method) 
                            VALUES ($booking_id, $uid, $total_price, 'Paid', '$p_method')";

            if ($conn->query($payment_sql) === TRUE) {
                echo "<script>
                        alert('Booking confirmed! Payment successful. Thank you!');
                        window.location='payment_details.php?bid=$booking_id';
                      </script>";
            } else {
                echo "Payment failed: " . $conn->error;
            }
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Package</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function checkLogin() {
            <?php if (!$uid): ?> 
                alert('You need to log in to book a package.');
                window.location = '../login.php'; // Redirect to login page
                return false; // Prevent form submission
            <?php endif; ?>
            return true; // Allow form submission if user is logged in
        }
    </script>
</head>
<body>
    <h1>Book <?php echo $package['pname']; ?></h1>
    <div class="package-details">
        <img src="<?php echo $package['i1']; ?>" alt="Package Image">
        <p>Location: <?php echo $package['l1']; ?></p>
        <p>Duration: <?php echo $package['d1']; ?></p>
        <p>Description: <?php echo $package['des']; ?></p>
        <p>Price: ₹<?php echo $package['price']; ?> per person</p>
    </div>

    <form action="book_form.php?pid=<?php echo $pid; ?>" method="POST" onsubmit="return checkLogin();">
        <label for="travel_date">Travel Date:</label>
        <input type="date" id="travel_date" name="travel_date" required><br><br>

        <label for="num_people">Number of People:</label>
        <input type="number" id="num_people" name="num_people" required><br><br>

        <label for="p_method">Payment Method:</label>
        <select id="p_method" name="p_method" required>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="UPI">UPI</option>
            <option value="Net Banking">Net Banking</option>
        </select><br><br>

        <button type="submit">Book Now</button>
    </form>
</body>
</html>

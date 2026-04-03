<?php
session_start();
$conn = new mysqli("localhost", "root", "", "tour_travel");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['uid'])) {
    echo "You need to log in.";
    exit;
}

$uid = $_SESSION['uid'];

$sql = "SELECT pay.*, r.fname, r.lname, pkg.pname, b.booking_date 
        FROM payments pay, bookings b, package pkg, reg1 r 
        WHERE pay.booking_id = b.booking_id 
        AND b.pid = pkg.pid 
        AND r.uid = b.uid 
        AND pay.uid = '$uid'
        ORDER BY pay.p_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
        }
        .payment-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }
        .payment-card h3 {
            color: #007BFF;
        }
        .info {
            margin: 10px 0;
            font-size: 16px;
        }
        .info strong {
            color: #333;
        }
        .status {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            display: inline-block;
        }
        .status.success {
            background: green;
        }
        .status.pending {
            background: orange;
        }
        .status.failed {
            background: red;
        }
        .btn {
            display: block;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Payment Details</h2>

    <?php if ($result->num_rows > 0) { ?>
        <?php while ($payment = $result->fetch_assoc()) { ?>
            <div class="payment-card">
                <h3><?php echo $payment['pname']; ?></h3>
                <p class="info"><strong>User:</strong> <?php echo $payment['fname'] . " " . $payment['lname']; ?></p>
                <p class="info"><strong>Booking Date:</strong> <?php echo $payment['booking_date']; ?></p>
                <p class="info"><strong>Amount Paid:</strong> ₹<?php echo $payment['amount']; ?></p>
                <p class="info"><strong>Payment Method:</strong> <?php echo $payment['p_method']; ?></p>
                <p class="info"><strong>Payment Date:</strong> <?php echo $payment['p_date']; ?></p>
                <p class="info"><strong>Status:</strong> 
                    <span class="status 
                        <?php echo strtolower($payment['p_status']) == 'success' ? 'success' : 
                                    (strtolower($payment['p_status']) == 'pending' ? 'pending' : 'failed'); ?>">
                        <?php echo ucfirst($payment['p_status']); ?>
                    </span>
                </p>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No payment records found.</p>
    <?php } ?>

    <a href="packeges.php" class="btn">Back to Home</a>
</div>

</body>
</html>

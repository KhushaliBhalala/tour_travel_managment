<!-- <?php
include("../conn.php");

$sql = "SELECT * FROM bookings";
$res = mysqli_query($con, $sql);

?> -->

<?php

$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * from bookings";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <link rel="stylesheet" href="adminpanel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            text-align: left;
            padding: 10px;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">Admin Panel</div>
        <ul>
            <li><a href="admin_panel.php"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="user_display.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="#categories"><i class="fas fa-list"></i> <span>Categories</span></a></li>
            <li><a href="pac_dis.php"><i class="fas fa-box"></i> <span>Packages</span></a></li>
            <li><a href="display_booking.php"><i class="fas fa-book"></i> <span>Bookings</span></a></li>
            <li><a href="#settings"><i class="fas fa-cogs"></i> <span>Settings</span></a></li>
            <li><a href="#logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="toggle-btn"><i class="fas fa-bars"></i></div>
            <div class="profile">
                <img src="https://via.placeholder.com/40" alt="Admin">
                <span>Admin</span>
            </div>
        </div><br>

        <!-- Users Table -->
        <div class="container">
            <h2>Booking details</h2>
            <table>
                <tr>
                    <th>booking_id</th>
                    <th>uid</th>
                    <th>pid</th>
                    <th>booking_date</th>
                    <th>travel_date</th>
                    <th>num_people</th>
                    <th>total_price</th>
                    <th>status</th>
                   
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                            <td>{$row['booking_id']}</td>
                             <td>{$row['uid']}</td>
                             <td>{$row['pid']}</td>
                             <td>{$row['booking_date']}</td>
                            <td>{$row['travel_date']}</td>
                            <td>{$row['num_people']}</td>
                            <td>{$row['total_price']}</td>
                            <td>{$row['status']}</td>
                          </tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <script>
        const toggleBtn = document.querySelector('.toggle-btn');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
        });
    </script>
</body>
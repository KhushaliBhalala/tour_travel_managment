<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }
//include("../conn.php");

$sql = "select pid, c.cname AS category, s1, pname, l1, d1,i1, price, date_created  from package p,cat1 c  where c.cid = p.cid";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Display</title>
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
                .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-btn {
            padding: 5px 10px;
            background-color: #2c3e50;
            color: white;
            border: none;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 100px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 5px 10px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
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

        <!-- Add New Package Button -->
        <div class="container">
            <h2>Packages</h2><br><br>
            <a href="pac_ins.php" style="padding:10px 15px; background-color: #2c3e50; color:white; text-decoration:none; border-radius:5px;">➕Add New Package</a><br><br>
            <table>
                <tr>
                    <th>Package ID</th>
                    <th>Category</th>
                    <th>Scope</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Duration</th>
                    <!-- <th>Description</th> -->
                    <th>Price</th>
                  <th>Image</th> 
                       <!-- <td><img src='{$row['i1']}' alt='Package Image' style='width:100px;height:100px;'></td>-->
                    <th>Date Created</th>
                    <th>Action</th>
                </tr>
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['pid']}</td>
                            <td>{$row['category']}</td>
                            <td>{$row['s1']}</td>
                            <td>{$row['pname']}</td>
                            <td>{$row['l1']}</td>
                            <td>{$row['d1']}</td>
                            <td>{$row['price']}</td>
                            <td>{$row['date_created']}</td>
                            <td><img src='{$row['i1']}' alt='Package Image' style='width:100px;height:100px;'></td>
                            <td>
                                <div class='dropdown'>
                                    <button class='dropdown-btn'>Action</button>
                                    <div class='dropdown-content'>
                                        <a href='pac_edit.php?pid={$row['pid']}'>Edit</a>
                                        <a href='pac_del.php?pid={$row['pid']}' onclick='return confirm(\"Are you sure you want to delete this package?\")'>Delete</a>
                                    </div>
                                </div>
                         </td>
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
</html>

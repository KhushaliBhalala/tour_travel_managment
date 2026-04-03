<?php

// include("../conn.php");
// $sql = "select id, name from cat1";
// $res = mysqli_query($con, $sql);

$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "select cid, cname from cat1";
$res = mysqli_query($conn,$sql);

if (isset($_POST['sub'])) {
    $pid = $_POST['pid'];
    $cid = $_POST['cid'];
    $s1 = $_POST['s1'];
    $pname = $_POST['pname'];
    $l1 = $_POST['l1'];
    $d1 = $_POST['d1'];
    $des = $_POST['des'];
    $price = $_POST['price'];

        $td = "uploads/";
    foreach ($_FILES["i1"]["tmp_name"] as $key => $tmpName) {
        $fn = basename($_FILES["i1"]["name"][$key]);
        $tf = $td . $fn;
       
        if (move_uploaded_file($tmpName, $tf)) {
            echo 'Uploaded successfully: ' . $fn . '<br>';
          //  echo "<img src='" . $tf . "' alt='Profile Picture' style='max-width:150px; max-height:150px;'><br><br>";
        } else {
            echo 'Failed to upload: ' . $fn . '<br>';
        }
    }

    $insert_sql = "INSERT INTO package (cid, s1, pname, l1, d1, des, price, i1)
                   VALUES ('$cid', '$s1', '$pname', '$l1', '$d1', '$des', '$price', '$tf')";

    if (mysqli_query($conn, $insert_sql)) {
        echo "insert successfully<br>";
    }else{
        echo "error in insertion<br>";
        }


}
?>

<!DOCTYPE html>
<html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="adminpanel.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
            <title>Add Package</title>
        </head>
        <style>
            /* Form Styling */
            form {
                width: 80%;
                max-width: 800px;
                margin: 0 auto;
                background-color: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            form input[type="text"],
            form textarea,
            form select {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                border: 1px solid #ccc;
                border-radius: 5px;
                font-size: 16px;
                box-sizing: border-box;
            }

            form textarea {
                height: 100px;
                resize: vertical;
            }

            form input[type="file"] {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
            }

            form input[type="submit"] {
                background-color: #4CAF50; /* Green */
                color: white;
                border: none;
                padding: 12px 20px;
                cursor: pointer;
                font-size: 16px;
                border-radius: 5px;
                transition: background-color 0.3s ease;
            }

            form input[type="submit"]:hover {
                background-color: #45a049;
            }

            /* Select and File Upload Styling */
            select, input[type="file"] {
                background-color: #fff;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

            select:focus, input[type="file"]:focus {
                border-color: #4CAF50;
            }

            label {
                font-size: 16px;
                font-weight: bold;
                color: #333;
            }

          
            .error-message {
                color: red;
                font-size: 14px;
                margin-top: 10px;
            }

          
            fieldset {
                border: 1px solid #ccc;
                border-radius: 5px;
                padding: 20px;
                margin-bottom: 20px;
            }
            section {
                margin-bottom: 20px;
            }
           
        </style>
    <body>

            <div class="sidebar">
                    <div class="logo">Admin Panel</div>
                    <ul>
                        <li><a href="#dashboard"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
                        <li><a href="user_display.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
                        <li><a href="#categories"><i class="fas fa-list"></i> <span>Categories</span></a></li>
                        <li><a href="pac_dis.php"><i class="fas fa-box"></i> <span>Packages</span></a></li>
                        <li><a href="#bookings"><i class="fas fa-book"></i> <span>Bookings</span></a></li>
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
                    </div><br><br>



        <h2> ➕ Add New Package</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            Package ID: <input type="hidden"  name="pid"><br><br>
            Select Category:
            <select name="cid">
                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <option value="<?php echo $row['cid']; ?>">
                        <?php echo $row['cname']; ?>
                    </option>
                <?php } ?>
            </select><br><br>

            Scope: 
            <select name="s1">
                <option value="domestic" selected>Domestic</option>
                <option value="international">International</option>
            </select>
            <br><br>

            Package Name: <input type="text" name="pname"><br><br>
            Location:<input type="text" name="l1"><br><br>
            Duration: <input type="text" name="d1"><br><br>
            Description: <textarea name="des"></textarea><br><br>
            Price: <input type="text" name="price"><br><br>
            <!-- Image: <input type="file" name="i1"><br><br> -->
            Image: <input type="file" name="i1[]" multiple><br><br>
            <input type="submit" value="Insert" name="sub">
        </form>

        <script>
            // Toggle Sidebar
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


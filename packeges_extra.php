<?php
        $conn = new mysqli("localhost", "root", "", "tour_travel");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $sql = "select * from package";
        $result = $conn->query($sql);
 ?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>packeges</title>
    <link rel="stylesheet" href="kba.css">
    <link rel="stylesheet" href="pack_drop_footer.css">
    <link rel="stylesheet" href="card.css">

    <style>
    * {
        margin: 0px;
        padding: 0px;
        box-sizing: border-box;

        /* font-family: sans-serif; */
    }

    .l_b {
        background-color: antiquewhite;
        font-size: 16px;
        font-weight: 550;
        padding: 4px 12px;
        border: 2px solid #000;
        border-radius: 5px;
        outline: none;
        margin-left: 20px;
    }

    body::-webkit-scrollbar {
        display: none;

    }

    .cen {
        padding: 20px 0;
        font-size: 45px;
        font-weight: bold;
        font-style: italic;
    }

    .card-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;

    }

    .card {
        width: 400px;
        border: 3px solid;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 2);
        margin: 20px;

    }

    .card img {
        width: 100%;
        height: auto;
    }

    .card-content {
        padding: 16px;

    }

    .card-content h3 {
        font-size: 28px;
        margin-bottom: 8px;
        font-weight: bolder;
    }

    .card-content p {
        color: black;
        font-size: 15px;


    }

    .card-content .btn {
        display: inline-block;
        padding: 8px 16px;
        background-color: #30475e;

        text-decoration: none;
        border-radius: 4px;
        margin-top: 16px;
        color: white;
        border: 2px solid #000;
        font-weight: bolder;
    }
    </style>
</head>

<body>
    <header>
        <table>
            <tr>
                <td><img src="photoes/adv.png" alt="Welcome Image"> </td>
                <td>
                    <h2 style="color:white;"> Travel</h2>
                </td>
            </tr>
        </table>

        <nav>
            <a href="main.php">Home</a>
            <a href="about.php">About us</a>
            <div class="dropdown">
                <a href="packages.php" class="dropdown-toggle">Packages</a>
                <ul class="dropdown-menu">
                    <li><a href="admin/family.php">Family</a></li>
                    <li><a href="admin/adv.php">Adventure</a></li>
                    <li><a href="admin/solo.php">Solo</a></li>
                    <li><a href="admin/hony.php">Honeymoon</a></li>
                </ul>
            </div>
            <a href="gallery.php">Gallery</a>
            <a href="book.php">Book</a>
            <a href="contact.php">Contact Us</a>
        </nav>


        <div>
            <?php
            

            if(isset($_SESSION['u1'])){
                echo '<span>welcome-'.($_SESSION['u1']).'</span>';
                echo '<a href="logout.php" class="l_b">Logout</a>';
            }else{
               echo ' <a href="login.php" class="l_b" style="color:black"> Login</a>';
              echo ' <a href="register.php" class="l_b" style="background-color:antiquewhite ;color:black; ">Register</a>';
               
            }
        ?>


        </div>

    </header>

    <body>
        <h1 style="text-align: center; margin-bottom: 30px;">Family Packages</h1>
        <div class="card-container">
            <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='card'>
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
            echo "<p style='text-align: center;'>No packages found!</p>";
        }
        ?>
        </div>



        <div class="footer">
            <!-- Left Content -->
            <div class="left-content">
                <p style="font-size: 25px; font-weight: bolder;">Wandering Tours & Travels Pvt. Ltd.</p>
                <p>
                    <b>Head Office Address:</b><br>
                    /G-6-7, River Palace,<br>
                    Near Navdi Ovara, Nanpura,<br>
                    Surat - 395001.<br>
                    Phone: 0261-4009797<br>
                    Email: contact@wandertravelsurat.com
                </p>
                <p>
                    <b>Ghod Dod Branch Address:</b><br>
                    U 3-4, Tribhuvan Complex,<br>
                    Opp. Shiv Shakti Sweets,<br>
                    Ghod Dod Road, Surat – 395001.<br>
                    Phone: 0261 2991005 & 0261 2991009<br>
                    Email: wandertourismgd@gmail.com
                </p>
            </div>

            <!-- Right Content -->
            <div class="right-content">
                <p><b>OTHER SERVICES</b></p>
                <p>
                    <span>&#187;</span>
                    Passport<br>
                    <span>&#187;</span>
                    Visa<br>
                    <span>&#187;</span>
                    International & Domestic Air Ticket<br>
                    <span>&#187;</span>
                    Travel Insurance<br>
                    <span>&#187;</span>
                    Car Rental<br>
                    <span>&#187;</span>
                    Car Go
                </p>
            </div>
        </div>


    </body>

</html>
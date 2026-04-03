<?php
session_start();
?>

<?php
$conn = new mysqli("localhost", "root", "", "tour_travel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM package";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages</title>
    <link rel="stylesheet" href="kba.css">
    <link rel="stylesheet" href="pack_drop_footer.css">
    <link rel="stylesheet" href="card1.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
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

    .cen {
        padding: 20px 0;
        font-size: 45px;
        font-weight: bold;
        font-style: italic;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: light;
        padding: 20px;
    }

    body::-webkit-scrollbar {
        display: none;

    }

    .wishlist {
        position: absolute;
        bottom: 10px;
        right: 10px;
        cursor: pointer;
        font-size: 28px;
    }

    .heart-icon {
        color: #888;
        ;
        transition: color 0.3s;
    }

    .red-heart {
        color: red;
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
            <a href="../main.php">Home</a>
            <a href="../about.php">About us</a>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle">Packages</a>
                <ul class="dropdown-menu">
                    <?php
                    $cat_sql = "SELECT * FROM cat1";
                    $cat_result = $conn->query($cat_sql);
                    if ($cat_result->num_rows > 0) {
                        while ($cat_row = $cat_result->fetch_assoc()) {
                            echo "<li><a href='category.php?cid={$cat_row['cid']}'>{$cat_row['cname']}</a></li>";
                        }
                    } else {
                        echo "<li>No categories found!</li>";
                    }
                    ?>
                </ul>
            </div>
            <a href="../gallery.php">Gallery</a>
            <a href="../book.php">Book</a>
            <a href="../contact.php">Contact Us</a>
        </nav>



        <div>
            <?php
            

            if(isset($_SESSION['u1'])){
                echo '<span>welcome-'.($_SESSION['u1']).'</span>';
                echo '<a href="../logout.php" class="l_b">Logout</a>';
            }else{
               echo ' <a href="../login.php" class="l_b" style="color:black"> Login</a>';
              echo ' <a href="../register.php" class="l_b" style="background-color:antiquewhite ;color:black; ">Register</a>';
               
            }
        ?>


        </div>
        <!-- book page/button::: <a href='book_form.php?pid={$row['pid']}' class='btn'>Book Now</a>  -->
    </header>
    <h1 style="text-align: center; margin-bottom: 30px;">Our Packages</h1>
    <div class="card-container">
        <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $wishlistClass = "";
            echo "
            <div class='card'>
                <div class='popup'>Click to book {$row['pname']}</div>
                
                <a href='book_form.php?pid={$row['pid']}'>
                    <img src='{$row['i1']}' alt='Package Image'>
                    <div class='card-content'>
                        <h3>{$row['pname']}</h3>
                        <p>Location: {$row['l1']}</p>
                        <p>Duration: {$row['d1']}</p>
                        <p>{$row['des']}</p>
                        <p class='price'>Price: ₹{$row['price']}</p>  
                    </div>
                </a>
                <div class='wishlist' onclick='toggleWishlist({$row['pid']}, this)'>
                    <span class='heart-icon $wishlistClass'>&#10084;</span>
                </div>
            </div>
            ";
           
            if (isset($_SESSION['uid'])) {
                $uid = $_SESSION['uid'];
                $pid = $row['pid'];

                // Check if the package is in the wishlist
                $wishlist_check = "SELECT * FROM wishlist WHERE uid='$uid' AND pid='$pid'";
                $wishlist_result = $conn->query($wishlist_check);
                if ($wishlist_result->num_rows > 0) {
                    $wishlistClass = "red-heart";
                }
            }
        }
    } else {
        echo "<p style='text-align: center;'>No packages found!</p>";
    }
    ?>
    </div><br><Br>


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
    <script>
    function toggleWishlist(pid, element) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "wishlist_action.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                if (xhr.responseText.trim() === "added") {
                    element.querySelector(".heart-icon").classList.add("red-heart");
                } else if (xhr.responseText.trim() === "removed") {
                    element.querySelector(".heart-icon").classList.remove("red-heart");
                }
            }
        };

        xhr.send("pid=" + pid);
    }
    </script>


</body>

</html>
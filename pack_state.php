
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kba.css">
    <title>state_packages</title>
    <style>
        .err{
            color:red;
        }
        .l_b{
            background-color:antiquewhite ;
            font-size: 16px;
            font-weight: 550;
            padding: 4px 12px;
            border: 2px solid #000;
            border-radius: 5px;
            outline: none;
            margin-left: 20px;
           }
           .background-image {
            /* position: absolute;  */
            width: 100%;
            height: 100%;
            
        }
        
    </style>
</head>

<body>


<header>
            <table><tr>
                <td><img src="adv.png" alt="Welcome Image"> </td>
                <td><h2> Tour-Travel</h2></td>
                </tr>
             </table>
        <nav>
            <a href="main.php">Home</a>
            <a href="about.php">About us</a>
            <a href="packeges.php">Packages</a>
            <a href="gallery.php">Gallery</a>
            <a href="book.php">Book</a>
            <a href="contact.php">Contact Us</a>
            </nav>
       
         <div><a href="login.php" class="l_b" style="color:black"> Login</a> 
         <!-- <a href="register.php" class="l_b" style="background-color:antiquewhite ;color:black;">Register</a></div> -->
        
    </header>
    
  
    <?php
$conn = mysqli_connect("localhost", "root", "", "tms");

$result = mysqli_query($conn, "SELECT * FROM state");

echo "<h2 style='font-family:sans-serif; color:#28a745;'>Latest Updates on Itineraries</h2>";
echo "<div style='display:flex; flex-wrap:wrap; gap:20px;'>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div style='width:300px; text-align:center; font-family:sans-serif;'>";
    echo "<a href='pack_city.php?state_id=" . $row['state_id'] . "' style='text-decoration:none; color:black;'>";
    echo "<img src='photoes/" . $row['state_image'] . "' alt='package image' style='width:100%; height:200px; object-fit:cover; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);'>";
    echo "<h3 style='margin-top:10px;'>" . $row['state_name'] . " Tour Packages</h3>";
    echo "</a>";
    echo "</div>";
}
                          

echo "</div>";
?>
</body>
</html>
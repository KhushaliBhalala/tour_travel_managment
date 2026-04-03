<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kba.css">
    <link rel="stylesheet" href="pack_drop_footer.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" />
    <title>HOME</title>
    <style>
    /* Animation for the header text */
    @keyframes an1 {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 2;
            transform: translateY(0);
        }
    }

    .header-text,
    .header-text1 {
        opacity: 0;
        animation: an1 2s ease infinite
    }

    /* if u take perticuler scroll bar that time
             id{
                ::-webkit-scrollbar
                    display: none;
            } */
    body::-webkit-scrollbar {
        display: none;

    }

    .err {
        color: red;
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

    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
    }

    .header-text {
        font-style: italic;
        position: absolute;
        top: 45%;
        left: 40%;
        font-size: 25px;
        font-weight: bold;
        color: darkblue;

    }

    .header-text1 {
        font-style: italic;
        position: absolute;
        top: 50%;
        left: 35%;
        font-size: 45px;
        font-weight: bold;
        color: darkblue;
    }

    .header-btn {
        background-color: antiquewhite;

        border: 2px solid #000;
        border-radius: 5px;
        outline: none;
        padding: 4px 12px;
        border: 2px solid #000;
        font-style: italic;
        top: 70%;
        left: 60%;
        font-size: 20px;
        font-weight: bold;
        color: black;
    }


    .cen {
        padding: 20px 0;
        font-size: 45px;
        font-weight: bold;

    }


    .about-con {
        display: flex;
        /* justify-content: center; */
        /* flex-wrap: wrap; */



    }

    .ab {
        width: 170px;
        /* background-color: antiquewhite; */
        border: 3px solid;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 2);
        margin: 30px;

    }

    .about-con {
        padding: 16px;

    }

    .about-con p {
        font-size: 15px;
        margin-bottom: 8px;
        font-weight: bolder;
    }

    .ab img {
        width: 100%;
    }

    .card-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;

    }

    .card {
        width: 325px;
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

    .fon {
        font-size: 17px;
        font-family: Sans-Serif;

    }
    </style>
</head>
<?php
$conn = new mysqli("localhost", "root", "", "tms");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM package";
$result = $conn->query($sql);
?>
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
                <!-- <a href="admin/packeges.php" class="dropdown-toggle">Packages</a> -->
                 <a href="pa.php">packages</a>
                <ul class="dropdown-menu">
                    <?php
                    $cat_sql = "SELECT * FROM category";
                    $cat_result = $conn->query($cat_sql);
                    if ($cat_result->num_rows > 0) {
                        while ($cat_row = $cat_result->fetch_assoc()) {
                            echo "<li><a href='category.php?cid={$cat_row['category_id']}'>{$cat_row['cat_name']}</a></li>";
                        }
                    } else {
                        echo "<li>No categories found!</li>";
                    }
                    ?>
                </ul>
            </div>
            <a href="gallery.php">Gallery</a>
            <a href="book.php">Book</a>
            <a href="contact.php">Contact Us</a>
        </nav>



        <div>
            <?php
            

                if(isset($_SESSION['user_name'])){
                    echo '<span>welcome-'.($_SESSION['user_name']).'</span>';
                    echo '<a href="logout.php" class="l_b">Logout</a>';
                }else{
                   echo ' <a href="login.php" class="l_b" style="color:black"> Login</a>';
                //   echo ' <a href="register.php" class="l_b" style="background-color:antiquewhite ;color:black; ">Register</a>';
                   
                }
            ?>

        </div>

    </header>
    <div>
        <script>
        i = 0;

        var images = [];


        images[0] = 'img_7.png';
        images[1] = 'img_6.png';
        images[2] = 'img_4.png';
        images[3] = 'img1_2.png';
        //images[4]="abc.png";

        function changeimages() {
            document.slideshow.src = images[i];
            if (i < images.length - 1) {
                i++;
            } else {
                i = 0;
            }
            setTimeout("changeimages()", 1500);
        }
        window.onload = changeimages;
        </script>
        <img src="" name="slideshow" width="100%">
    </div>


    <div class="header-text">Tired Of Busy Life???? </div>
    <div class="header-text1">
        Take a Break & <br>
        Find Joy in the Journey.....<br>
        <a href="#" class="header-btn"> Dicover Tour</a>
    </div>

    <div class="cen">
        <center>Our Services</center>
    </div>

    <div class="about-con">
        <div class="ab">
            <img src="photoes\trekking.png">
            <div class="about-con">
                <p> TRACKKING</p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\food1.png">
            <div class="about-con">
                <p>FOOD & BEVERAGE </p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\adve1.png">
            <div class="about-con">
                <p>ADVENTURE</p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\to_gu.png">
            <div class="about-con">
                <p> TOUR GUIDE</p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\trans.png">
            <div class="about-con">
                <p>TRNSPORTATION</p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\c_s1.png">
            <div class="about-con">
                <p>24/7 CUSTOMER<br> SUPPORT</p>
            </div>
        </div>
        <div class="ab">
            <img src="photoes\f_a.png">
            <div class="about-con">
                <p>FIRST AID</p>
            </div>
        </div>
    </div>


    <table>

        <tr>
            <td> <img src="photoes\about.png" width="400" height="450" style="margin-left:65px;padding:25px 0; "></td>
            <td>
                <div style="background-color:#D1EAF0;padding:15px;">
                    <div class="cen" style="margin-left:15px;">
                        <p>About Us</p>
                    </div>

                    <div class="fon">
                        <p>* Discover your next adventure with us!
                        <p>
                        <p>* we specialize in creating personalized travel experiences tailored to your unique
                            preferences.</p>
                        <p>* From dream vacations and cultural explorations to thrilling adventures,we handle every
                            detail so you can focus on making memories.</p>
                        <p>* Let us turn your travel dreams into reality!!!!!!
                        <p>
                            <br><br>
                            <a href="about.php" class="l_b" style="background-color: #30475e ;color:white;">READ
                                MORE</a>

                    </div>

            </td>
        </tr>
    </table>
    <div class="cen">
        <center> Our Packages</center>
    </div>

    <div class="card-container">
        <div class="card">
            <img src="photoes\munnar.png">
            <div class="card-content">
                <h3> MUNNAR</h3>
                <p>* When visiting Munnar, Kerala, guests should head to its famous evergreen tea plantations.</p><br>
                <h4> 🚂5000 ®<br> 🏨3000 ® </h4>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>

        <div class="card">
            <img src="photoes\taj.png" height="208px">
            <div class="card-content">
                <h3> AGRA</h3>
                <p>* Agra, Uttar Pradesh is one of the most famous cities in India.</p><br>
                <h4> 🚂5000 ®<br> 🏨3000 ® </h4>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>

        <div class="card">
            <img src="photoes\ayodhya.png">
            <div class="card-content">
                <h3>AYODHYA</h3>
                <p>* Ayodhya is a city situated on the banks of the Saryu river in the Indian state of Uttar Pradesh</p>
                <br>
                <h4> 🚂5000 ®<br> 🏨3000 ® </h4>
                <a href="book.php" class="btn">Book Now</a>
            </div>
        </div>
    </div><br><br>

    <center><a href="packeges.php" class="l_b" style="background-color: #30475e;color:white;padding:10px;">READ MORE</a>
        <center>

            <br><br>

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
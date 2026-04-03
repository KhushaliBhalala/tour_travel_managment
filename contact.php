<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kba.css">
    <title>Document</title>

    <style>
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

    body::-webkit-scrollbar {
        display: none;

    }

    .footer {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 20px 50px;
        background-color: #1D2951;
        color: white;
    }

    .footer .left-content,
    .footer .right-content {
        flex: 1;
    }

    .footer .left-content {
        margin-right: 20px;
    }

    .footer .left-content p,
    .footer .right-content p {
        margin: 0 0 15px;
    }

    .footer .left-content p b,
    .footer .right-content p b {
        font-size: 20px;
    }

    .footer .right-content {
        text-align: center;
    }

    .footer .right-content p {
        line-height: 1.8;
    }
    </style>
</head>

<body>
    <?php
        session_start();
        $u1 = $p1 = $r1 = $c1 = $e1 = "";
        $u_err = $p_err = $c_err = $r_err = $e_err =$both_err= "";
        $valid = true;

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            include("conn.php");
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $u_av = false;
            if (empty($_POST["u1"])) {
                $u_err = "Please Enter Username";
                $valid = false;
            } else {
                $u1 = $_POST["u1"];
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $u1)) {
                    $u_err = "Only Contain Letters, Numbers & Underscores";
                    $valid = false;
                } else {
                    $result = mysqli_query($con, "SELECT * FROM reg1 WHERE u1='$u1'");
                    if (mysqli_num_rows($result) > 0) {
                        $u_av = true;
                    }
                }
            }

            $e_av = false;
            if (empty($_POST["e1"])) {
                $e_err = "Please Enter E-mail";
                $valid = false;
            } else {
                $e1 = $_POST["e1"];
                if (!filter_var($e1, FILTER_VALIDATE_EMAIL)) {
                    $e_err = "Invalid E-mail Format";
                    $valid = false;
                } else {
                    $result = mysqli_query($con, "SELECT * FROM reg1 WHERE e1='$e1'");
                    if (mysqli_num_rows($result) > 0) {
                        $e_av = true;
                    }
                }
            }

            if ($u_av && $e_av) {
                $both_err = "Both Username and E-mail already exist. Please take another!!!";
                $valid = false;
            } else if ($u_av) {
                $u_err = "Username already exists";
                $valid = false;
            } else if ($e_av) {
                $e_err = "E-mail already exists";
                $valid = false;
            }

            if (empty($_POST["p1"])) {
                $p_err = "Please Enter Password";
                $valid = false;
            } else {
                $p1 = $_POST["p1"];
                if (!preg_match('/^[a-zA-Z][a-zA-Z0-9!@#$%^&*-+]{5,}$/', $p1)) {
                    $p_err = "At Least 5 Characters & Start With a Letter";
                    $valid = false;
                }
            }

            if (empty($_POST["r1"])) {
                $r_err = "Please Re-enter Password";
                $valid = false;
            } else {
                $r1 = $_POST["r1"];
                if ($p1 !== $r1) {
                    $r_err = "Passwords do not match";
                    $valid = false;
                }
            }

            if (empty($_POST["c1"])) {
                $c_err = "Please Enter Contact Number";
                $valid = false;
            } else {
                $c1 = $_POST["c1"];
                if (!preg_match('/^[789]{3}[0-9]{7}$/', $c1)) {
                    $c_err = "Only Enter Numbers & start with 789 (e.g., 7897898765)";
                    $valid = false;
                }
            }

            if ($valid) {
            
               // $pass=password_hash($_POST['p1'],PASSWORD_BCRYPT);
                $sql = "INSERT INTO reg1 VALUES ('$u1', '$p1', '$r1', '$e1', '$c1')";
                
                if (mysqli_query($con, $sql)) {
                    echo "
                        <script type='text/javascript'>alert('Successfully Registered'); 
                        window.location='login.php';
                        </script>
                        ";
                } else {
                    echo "Error: " . mysqli_error($con);
                }
                mysqli_close($con);
            }
        }
?>


    <header>
        <table>
            <tr>
                <td><img src="photoes\adv.png" alt="Welcome Image"> </td>
                <td>
                    <h2 style="color:white;"> Travel</h2>
                </td>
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

    <div class="popup-con" id="reg_pop">
        <!-- <img src="img3.png" alt="nature" class="background-image"> -->
        <div class="popup">
            <form action="" method="POST">
                <h2>
                    <span>Contact Form</span>
                    <button type="reset" onclick="popup('reg_pop')">X</button>
                </h2>


                <input type="text" placeholder="Enter Name" name="u1">
                <span class="err"><?php echo $u_err; ?></span>


                <input type="text" placeholder="E-mail" name="e1">
                <span class="err"><?php echo $e_err; ?></span>

                <input type="text" placeholder="Contect Number" name="c1">
                <span class="err"><?php echo $c_err; ?></span>

                <input type="texterea" placeholder="Your Message" name="c1">
                <span class="err"><?php echo $c_err; ?></span>
                <textarea id="subject" name="subject" placeholder="Write something.." style="height:200px"></textarea>
                <br><br><br>

                <button type="Submit" class="res_btn" name="reg">Submit</button><br><br>
                <span class="err"><?php echo $both_err; ?></span>
            </form>


        </div>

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
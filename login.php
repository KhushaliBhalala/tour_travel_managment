<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="kba.css"> 
    <title>Login</title>
    <style>

        .err {
            color: red;
        }

        .l_b {
            background-color:antiquewhite ;
            font-size: 16px;
            font-weight: 550;
            padding: 4px 12px;
            border: 2px solid #000;
            border-radius: 5px;
            outline: none;
            margin-left: 20px;
           text-decoration: none; 
            color: black; 
        }

        .l_b:hover {
            background-color: #5bbf9f; 
        }

        nav a {
            margin-right: 10px;
        }
        div.popup-con div.popup label input[type=checkbox]{
           
            width:15px;
            height:15px;
            margin:0;
            margin-right:5px;
        }
       
    </style>
</header>

<body>
<?php
    session_start();

    $u1 = $p1 = "";
    $u_err = $p_err =$r_err= "";
    $valid = true;
        if (isset($_COOKIE['username']) && (isset($_COOKIE['password'])) ) {
            $us1 = $_COOKIE['username'];
            $ps1=$_COOKIE['password'];
        }
        else{
            $us1="";
            $ps1="";
        }

    
   

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (empty($_POST["u1"])) {
            $u_err = "Please Enter Username";
            $valid = false;
        } else {
            $u1 = $_POST["u1"];
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $u1)) {
                $u_err = "Only Contain Letters, Numbers & Underscores";
                $valid = false;
            }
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
        if ($valid) {
            include("conn.php");
    
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }
    
            $query = "SELECT * FROM `reg1` WHERE `u1` = '$u1'";
            $result = mysqli_query($con, $query);
    
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
    
                if ($row['p1'] == $p1)
                 {
                    $_SESSION['uid'] = $row['uid'];
                    $_SESSION['u1'] = $u1;

                    echo 
                        "<script type='text/javascript'>
                         alert('Successfully Login'); 
                         window.location='main.php'
                         ;
                         </script>";
    
                    if (isset($_POST["rem"])) {
                        setcookie("username", $u1);// setcookie('username', $u1,time()+(60*60*24));
                        setcookie('password', $p1);

                    } else {
                        setcookie('username', "");
                        setcookie('password', "");

                    }
    
                } else {
                    $p_err = "Invalid Password";
                    $valid = false;
                }
            } else {
                
                $r_err = "User not available. Please register first and then log in.";
                $valid = false;
            }

            // if($_POST["capcha"]!=$_SESSION["capcha"] or $_SESSION["capcha"]=='')
            // {
            //     echo 
            //     "<script type='text/javascript'>
            //      alert('Capcha is incorrect'); 
            //      </script>";
            // }else{
            //     echo 
            //     "<script type='text/javascript'>
            //      alert('capcha is correct'); 
            //      </script>";
            // }
    
            mysqli_close($con);
        }
    }

    ?> 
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
            <a href="f">Contact Us</a>
        </nav>
        <div>
            <a href="login.php" class="l_b">Login</a>
        </div>
    </header>
    

    <div class="popup-con">
        <div class="popup">
            <form action="" method="POST">
           
                <h2>
                
                    <span>User Login</span>
                     <!-- <button type="reset" onclick="popup('login_pop')">X</button>  -->
                    
                    </h2> 
             
                <input type="text" placeholder="Username" name="u1" value="<?php echo $us1?>">
                <span class="err"><?php echo $u_err; ?></span>

                <input type="password" placeholder="Password" name="p1" value="<?php echo $ps1?>">
                <span class="err"><?php echo $p_err; ?></span>

                <label>
                <input type="checkbox" name="rem" >
                <label style="color: #30475e; font-weight: 550;font-size: 18px;">Remember Me</label><br>
                <br>

                <!-- <input type="text" name="capcha" placeholder="enter chepcha">
                <img src="ca.php"><br>
                -->
                <button type="submit" class="login_btn" name="login">LOGIN</button><br>
                <span class="err"><?php echo $r_err; ?></span><br>
              
           
                <label>Don't Have Account???</label>
                <a href="register.php" style="color: blue; font-weight: bold;">Sign up now</a>

            </form>
          
        </div> 
        <div class= "checkbox-container"></div>

         <!-- <img src="img2.png" alt="nature" class="background-image"> -->
    </div>

</body>

</html>
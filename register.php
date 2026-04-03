
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="kba.css">
    <title>Register</title>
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

<?php
        session_start();
       $first_name=$last_name= $user_name = $password = $contact = $email = "";
      $f_err=$l_err=  $u_err = $p_err = $c_err = $e_err = $both_err= "";
        $valid = true;

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            include("conn.php");
            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $user_name = $_POST['user_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $contact = $_POST['contact'];


            if (empty($_POST["first_name"])) {
                $f_err = "Please Enter name";
                $valid = false;
            } else {
                $first_name = $_POST["first_name"];
                if (!preg_match('/^[a-zA-Z]+$/', $first_name))  {
                    $f_err = "only contain Letter";
                    $valid = false;
                }
            }

            if (empty($_POST["last_name"])) {
                $l_err = "Please Enter lastname";
                $valid = false;
            } else {
                $last_name = $_POST["last_name"];
                if (!preg_match('/^[a-zA-Z]+$/', $last_name))  {
                    $l_err = "only contain Letter";
                    $valid = false;
                }
            }

            $u_av = false;
            if (empty($_POST["user_name"])) {
                $u_err = "Please Enter Username";
                $valid = false;
            } else {
                $user_name = $_POST["user_name"];
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $user_name)) {
                    $u_err = "Only Contain Letters, Numbers & Underscores";
                    $valid = false;
                } else {
                    $result = mysqli_query($con, "SELECT * FROM user WHERE user_name='$user_name'");
                    if ($result && mysqli_num_rows($result) > 0) {
                        $u_av = true;
                    }
                }
            }

            $e_av = false;
            if (empty($_POST["email"])) {
                $e_err = "Please Enter E-mail";
                $valid = false;
            } else {
                $email = $_POST["email"];
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $e_err = "Invalid E-mail Format";
                    $valid = false;
                } else {
                    $result = mysqli_query($con, "SELECT * FROM user WHERE email='$email'");
                    if ($result && mysqli_num_rows($result) > 0) {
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

            if (empty($_POST["password"])) {
                $p_err = "Please Enter Password";
                $valid = false;
            } else {
                $password = $_POST["password"];
                if (!preg_match('/^[a-zA-Z][a-zA-Z0-9!@#$%^&*-+]{5,}$/', $password)) {
                    $p_err = "At Least 5 Characters & Start With a Letter";
                    $valid = false;
                }
            }

            // if (empty($_POST["r1"])) {
            //     $r_err = "Please Re-enter Password";
            //     $valid = false;
            // } else {
            //     $r1 = $_POST["r1"];
            //     if ($p1 !== $r1) {
            //         $r_err = "Passwords do not match";
            //         $valid = false;
            //     }
            // }

            if (empty($_POST["contact"])) {
                $c_err = "Please Enter Contact Number";
                $valid = false;
            } else {
                $contact = $_POST["contact"];
                if (!preg_match('/^[0-9]{10}$/', $contact)) {
                    $c_err = "Only Enter Numbers";
                    $valid = false;
                }
            }

            if ($valid) {
            
               // $pass=password_hash($_POST['p1'],PASSWORD_BCRYPT);
                $sql = "INSERT INTO user(first_name,last_name,user_name,password,email,contact) VALUES ('$first_name','$last_name','$user_name', '$password', '$email', '$contact')";
                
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
    
    <div class="popup-con"  id="reg_pop">
    <!-- <img src="img3.png" alt="nature" class="background-image"> -->
    <div class="popup">
        <form action="" method="POST">
            <h2>
                <span>User Register</span>
                <button type="reset" onclick="popup('reg_pop')">X</button>
            </h2>
           
       
            <input type="text" placeholder="Firstname" name="first_name">
            <span class="err"><?php echo $f_err; ?></span>

            <input type="text" placeholder="Lastname" name="last_name">
            <span class="err"><?php echo $l_err; ?></span>

            <input type="text" placeholder="Username" name="user_name">
            <span class="err"><?php echo $u_err; ?></span>

            <div style="position: relative;">
                <input type="password" placeholder="Password" name="password" id="password">
                <span onclick="togglePassword()" style="position: absolute; right: 10px; top: 30%; transform: translateY(-50%); cursor: pointer;">
                    👁️‍🗨️
                </span>
          </div>
            <span class="err"><?php echo $p_err; ?></span>

            <!-- <input type="Password" placeholder="Re-enter the Password" name="r1">
            <span class="err"><?php echo $r_err; ?></span> -->

            <input type="text" placeholder="E-mail" name="email">
            <span class="err"><?php echo $e_err; ?></span>

            <input type="text" placeholder="Contect Number" name="contact">
            <span class="err"><?php echo $c_err; ?></span>

            
            <button type="Submit" class="res_btn" name="reg">REGISTER</button><br><br>
            <span class="err"><?php echo $both_err; ?></span>
        </form>
        
        
    </div>

</div> 
        
     <script>
        
    function togglePassword() {
        var passField = document.getElementById("password");
        if (passField.type === "password") {
            passField.type = "text";
        } else {
            passField.type = "password";
        }
    }

     </script>   
</body>
</html>

